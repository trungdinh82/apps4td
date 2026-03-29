// cashier_offline_engine.js – Resilient Offline UI Rendering
console.log('[Cashier Offline Engine] Loaded v1.0');

function cashier_loadOfflineOrders() {
    try { return JSON.parse(localStorage.getItem('ORDER_OFFLINE_LIST') || '[]'); }
    catch(e) { return []; }
}
function cashier_loadOnlineUnpaidOrders() {
    try { return JSON.parse(localStorage.getItem('CASHIER_ONLINE_UNPAID_LIST') || '[]'); }
    catch(e) { return []; }
}
function cashier_getAllPendingOrders() {
    var newOffline = cashier_loadOfflineOrders();
    var cachedOnline = cashier_loadOnlineUnpaidOrders();
    
    // Deduplication: Map existing online tables
    var onlineMap = {};
    
    // 1. From Cached Data
    cachedOnline.forEach(function(o) {
        try {
            var data = (typeof o === 'string') ? JSON.parse(o) : o;
            if (data && data.package_input) onlineMap[data.package_input] = true;
        } catch (e) {}
    });

    // 2. From DOM: real cashier tiles are div.tableImage that contain span.check_duplicate (ignore nested img.tableImage)
    $('#loading_page .tableImage').not('.offline-card').filter(function() {
        return $(this).find('span.check_duplicate').length > 0;
    }).each(function() {
        var el = $(this);
        // Look for any text that looks like a table number in likely containers
        var possibleNumbers = [
            el.find('.table_number').text().trim(),
            el.find('.check_duplicate').attr('ref2') ? el.find('.check_duplicate').attr('ref2').split(',')[0].trim() : '',
            el.find('b').first().text().trim(), // Often table numbers are in bold
            el.find('div').first().text().trim()
        ];
        
        // Also try image src extraction
        var imgSrc = el.find('img[src*="/table/"]').attr('src');
        if (imgSrc) {
            var m = imgSrc.match(/\/table\/([^\/]+)\.jpg/i);
            if (m && m[1]) possibleNumbers.push(m[1].trim());
        }

        possibleNumbers.forEach(function(tNum) {
            if (tNum && !isNaN(tNum)) {
                onlineMap['dine--' + tNum] = true;
                onlineMap['dine_in--' + tNum] = true;
                onlineMap['togo--' + tNum] = true;
                onlineMap['delivery--' + tNum] = true;
            }
        });
    });

    var merged = [];
    // 1. Add all online orders
    cachedOnline.forEach(function(o) {
        try { 
            var data = (typeof o === 'string') ? JSON.parse(o) : o;
            merged.push(data);
        } catch(e) {}
    });

    // 2. Add offline orders ONLY if they don't exist online
    newOffline.forEach(function(o) {
        try { 
            var data = (typeof o === 'string') ? JSON.parse(o) : o;
            if (data && data.package_input && onlineMap[data.package_input]) {
                return; // Duplicate found, skip
            }
            merged.push(data);
        } catch(e) {}
    });
    return merged;
}

window.renderOfflineOrderCard = function(order) {
    if (!order) return '';
    var tableNum = (order.package_input || '').split('--')[1] || 'OFF';
    var type = (order.package_input || '').split('--')[0] || 'offline';
    var oid = order.orderId || (order.timestamp || Math.random().toString(36));
    var oidSafe = String(oid).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    
    var items = '';
    if (order.cart_key && order.cart_value) {
        var len = order.cart_key.length;
        var limit = Math.min(len, 2);
        for (var i = 0; i < limit; i++) {
            var itemName = (order.cart_key[i].split(': ')[1] || order.cart_key[i]);
            items += "<div style='font-size:0.85em; width:120px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0 auto;'>" + order.cart_value[i] + " x " + itemName + "</div>";
        }
        if (len > 2) items += "<div style='font-size:0.8em; font-style:italic; color:#666;'>and more...</div>";
    }
    
    var note = order.note_delimiter ? "<div style='font-size:0.8em; width:120px; color:#b00; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0 auto;'>" + order.note_delimiter + "</div>" : '';
    var timeStr = order.timestamp ? new Date(order.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : '';
    var serverStr = order.user_nickname ? order.user_nickname : 'Unknown';
    var serverAndTime = "<div style='font-size:0.75em; color:#555; margin-top:2px; width:120px; margin-left:auto; margin-right:auto; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;'>By: " + serverStr + (timeStr ? " - " + timeStr : "") + "</div>";
    
    var badge = "<div style='position:absolute;top:2px;right:2px;background:#dc3545;color:white;padding:1px 4px;border-radius:4px;font-size:0.75em;font-weight:bold;z-index:2;'>OFFLINE</div>";
    var payBtn = "<div style='margin-top:auto; padding-bottom:5px;'><button class='btn btn-warning btn-sm' style='padding:2px 8px; font-weight:bold; font-size:0.85em;' onclick=\"openOfflineOrder('" + oidSafe + "')\">View / Pay</button></div>";

    // Use inline-block and fixed dimensions for maximum cross-browser stability (Brave fix)
    return "<div class='tableImage offline-card' data-offline-oid='" + oidSafe + "' style='display:inline-block; vertical-align:top; position:relative; width:135px !important; height:200px !important; background:#fffbe6; border:2px solid #dc3545; padding:5px; box-sizing:border-box; text-align:center; box-shadow:0 2px 4px rgba(0,0,0,0.1); margin:10px; overflow:hidden;'>" +
        badge +
        "<div style='font-size:3.5em; font-weight:bold; color:#333; line-height:1.2; margin-top:10px;'>" + tableNum + "</div>" +
        "<div style='font-size:0.9em; color:#007bff; font-weight:bold; margin-bottom:5px;'>" + type.toUpperCase() + "</div>" +
        "<div style='height:75px; overflow:hidden;'>" + items + note + "</div>" +
        serverAndTime +
        payBtn +
    "</div>";
};

window.displayOfflineOrdersOnly = function() {
    if (navigator.onLine) {
        $('#offline_indicator').hide();
    }
    var allPending = cashier_getAllPendingOrders();
    // Only filter the ones that ARE truly offline
    var offlineOnly = allPending.filter(function(o) {
        return o && (!o.orderId || String(o.orderId).startsWith('offline'));
    });

    console.log('[Cashier Engine] Refreshing Offline UI (True Offline Remaining: ' + offlineOnly.length + ')');
    
    // ─── Target Only Offline Elements (Brave Fix: Don't wipe server UI) ──
    $('.offline-mode-message').remove();
    $('.offline-orders-group').remove();
    
    // Pink banner only when browser is actually offline (not when #offline_indicator stuck visible)
    if (!navigator.onLine) {
        var offlineMessage =
            "<div class='offline-mode-message' style='margin:20px 0;padding:15px;background:#f8d7da;border:2px solid #dc3545;border-radius:8px;text-align:center;'>" +
            "<h3 style='color:#721c24;margin-bottom:10px;'><span style='background:#dc3545;color:white;padding:4px 8px;border-radius:4px;font-size:0.8em;margin-right:10px;'>OFFLINE MODE</span>Cashier Page</h3>" +
            "<p style='color:#721c24;font-size:1.1em;'>No internet connection – showing " + offlineOnly.length + " offline orders.</p>" +
            "</div>";
        $('#loading_page').prepend(offlineMessage);
    }
    
    if (offlineOnly.length > 0) {
        var groupHtml = "<div class='offline-orders-group' style='clear:both;width:100%;margin-top:30px; display:inline-block; text-align:center;'>";
        groupHtml += "<h3 style='color:#dc3545; text-align:left; width:100%; margin-bottom:10px;'>&#128683; Offline Orders (" + offlineOnly.length + ")</h3>";
        offlineOnly.forEach(function(order) {
            groupHtml += renderOfflineOrderCard(order);
        });
        groupHtml += "</div><hr class='offline-orders-group' style='border:1px solid #dc3545; margin-bottom:30px;'>";
        
        // Inject AFTER the message or at the TOP of loading_page
        if ($('.offline-mode-message').length > 0) {
            $('.offline-mode-message').after(groupHtml);
        } else {
            $('#loading_page').prepend(groupHtml);
        }
        
        // ─── Visual Fail-Safe (Final Pass) ──────────────────────────────
        // If the server JUST finished drawing online tables, we might have missed them in the first scan.
        // We hide them now by looking at the actual text on screen.
        var serverNums = {};
        $('#loading_page .tableImage').not('.offline-card').filter(function() {
            return $(this).find('span.check_duplicate').length > 0;
        }).each(function() {
            var onEl = $(this);
            var onNum = '';
            if (onEl.find('.table_number').length) onNum = onEl.find('.table_number').text().replace(/\s+/g, '').toUpperCase();
            else if (onEl.find('b').length) onNum = onEl.find('b').first().text().replace(/\s+/g, '').toUpperCase();
            if (onNum) serverNums[onNum] = true;
        });
        $('.offline-card').each(function() {
            var offEl = $(this);
            var offNum = offEl.find('div').eq(1).text().replace(/\s+/g, '').toUpperCase();
            if (offNum && serverNums[offNum]) {
                console.log('[Cashier Engine] Hiding duplicate offline card for Table:', offNum);
                offEl.hide();
            }
        });
    }
};

window.cashier_refreshOfflineUI = function() {
    console.log('[Cashier Engine] Manual refresh triggered');
    $('#offline_indicator').show();
    displayOfflineOrdersOnly();
};

var _lastOfflineEngineStr = '';
var _isSyncingEngine = false;
var _syncEngineLockSince = 0;
var _SYNC_ENGINE_LOCK_MAX_MS = 120000;
var _offlinePollIntervalId = null;

function cashier_engine_stopOfflinePolling() {
    if (_offlinePollIntervalId !== null) {
        clearInterval(_offlinePollIntervalId);
        _offlinePollIntervalId = null;
    }
}
window.cashier_engine_stopOfflinePolling = cashier_engine_stopOfflinePolling;

function cashier_engine_offlinePollTick() {
    if (navigator.onLine) {
        cashier_engine_stopOfflinePolling();
        return;
    }
    var str = localStorage.getItem('ORDER_OFFLINE_LIST') || '[]';
    if (str !== _lastOfflineEngineStr) {
        _lastOfflineEngineStr = str;
        cashier_refreshOfflineUI();
    }
    if (typeof window.cashier_onOfflinePollTick === 'function') {
        window.cashier_onOfflinePollTick();
    }
}

window.cashier_engine_startOfflinePolling = function() {
    cashier_engine_stopOfflinePolling();
    if (navigator.onLine) {
        return;
    }
    _lastOfflineEngineStr = localStorage.getItem('ORDER_OFFLINE_LIST') || '[]';
    _offlinePollIntervalId = setInterval(cashier_engine_offlinePollTick, 5000);
}

function cashier_engine_syncAll() {
    if (_isSyncingEngine && _syncEngineLockSince > 0 && (Date.now() - _syncEngineLockSince) > _SYNC_ENGINE_LOCK_MAX_MS) {
        console.warn('[Cashier Engine] Sync lock timeout, releasing');
        _isSyncingEngine = false;
        _syncEngineLockSince = 0;
    }
    var list = cashier_loadOfflineOrders();
    if (_isSyncingEngine || list.length === 0 || !navigator.onLine) return;
    if (typeof window.cashier_site_url === 'undefined' || !window.cashier_site_url) {
        console.warn('[Cashier Engine] cashier_site_url missing; skip sync');
        return;
    }

    _isSyncingEngine = true;
    _syncEngineLockSince = Date.now();
    console.log('[Cashier Engine] Starting background sync for ' + list.length + ' orders...');
    
    var successBatch = 0;
    var processNext = function(idx) {
        if (idx >= list.length) {
            _isSyncingEngine = false;
            _syncEngineLockSince = 0;
            // If we synced something, reload to show them in the server list
            if (successBatch > 0) {
                console.log('[Cashier Engine] Sync batch complete, reloading page...');
                setTimeout(function() { window.location.reload(); }, 1000);
            }
            return;
        }
        var orderData;
        try {
            orderData = (typeof list[idx] === 'string') ? JSON.parse(list[idx]) : list[idx];
        } catch (parseErr) {
            console.warn('[Cashier Engine] Bad queue entry at index', idx);
            setTimeout(function() { processNext(idx + 1); }, 400);
            return;
        }

        $.ajax({
            url: window.cashier_site_url + "loading",
            type: "post",
            data: {
                type: "save_cart",
                cart_key: orderData.cart_key,
                cart_value: orderData.cart_value,
                cart_combo: JSON.stringify(orderData.cart_combo || []),
                addon: orderData.addon,
                note_delimiter: orderData.note_delimiter,
                package_input: orderData.package_input,
                print_to_kit: orderData.print_to_kit,
                user_nickname: orderData.user_nickname,
                hold_position_list: orderData.hold_position_list,
            },
            success: function(data) {
                var d = (data === null || data === undefined) ? '' : String(data);
                if (d != "redo" && d.indexOf("no_create") === -1) {
                    console.log('[Cashier Engine] Order synced or exists on server, removing:', orderData.orderId);
                    successBatch++;
                    var currentList = cashier_loadOfflineOrders();
                    var newList = [];
                    currentList.forEach(function(item) {
                        try {
                            var itemData = (typeof item === 'string') ? JSON.parse(item) : item;
                            if (itemData.orderId !== orderData.orderId) {
                                newList.push(item);
                            }
                        } catch(e) { newList.push(item); }
                    });
                    localStorage.setItem('ORDER_OFFLINE_LIST', JSON.stringify(newList));
                } else {
                    console.log('[Cashier Engine] Sync deferred (server busy):', orderData.orderId);
                }
                setTimeout(function() { processNext(idx + 1); }, 1000);
            },
            error: function() {
                console.log('[Cashier Engine] Sync network error, continuing batch:', orderData.orderId);
                setTimeout(function() { processNext(idx + 1); }, 1000);
            }
        });
    };
    processNext(0);
}

window.addEventListener('online', function() {
    console.log('[Cashier Engine] Event: Online');
    cashier_engine_stopOfflinePolling();
    $('#offline_indicator').hide();
    if (typeof cashier_engine_syncAll === 'function') {
        cashier_engine_syncAll();
    }
    if (typeof displayOfflineOrdersOnly === 'function') {
        displayOfflineOrdersOnly();
    }
    setTimeout(function() { window.location.reload(); }, 2000);
});

window.addEventListener('offline', function() {
    console.log('[Cashier Engine] Event: Offline');
    $('#offline_indicator').show();
    if (typeof displayOfflineOrdersOnly === 'function') {
        displayOfflineOrdersOnly();
    }
    if (typeof window.cashier_engine_startOfflinePolling === 'function') {
        window.cashier_engine_startOfflinePolling();
    }
});

if (typeof navigator !== 'undefined' && !navigator.onLine) {
    window.cashier_engine_startOfflinePolling();
}

setTimeout(function() {
    if (typeof navigator !== 'undefined' && navigator.onLine && cashier_loadOfflineOrders().length > 0) {
        cashier_engine_syncAll();
    }
}, 4000);
