console.log('[Cashier Offline] cashier.js loaded v2.0 (orderId-based)');

// ─── localStorage helpers ────────────────────────────────────────────────────

function cashier_loadOfflineOrders() {
    try { return JSON.parse(localStorage.getItem('ORDER_OFFLINE_LIST') || '[]'); }
    catch (e) { return []; }
}

function cashier_saveOfflineOrders(list) {
    localStorage.setItem('ORDER_OFFLINE_LIST', JSON.stringify(list));
}

function cashier_loadPaidList() {
    try { return JSON.parse(localStorage.getItem('CASHIER_OFFLINE_PAID_LIST') || '[]'); }
    catch (e) { return []; }
}

function cashier_savePaidList(list) {
    localStorage.setItem('CASHIER_OFFLINE_PAID_LIST', JSON.stringify(list));
}

function cashier_loadOnlineUnpaidOrders() {
    try { return JSON.parse(localStorage.getItem('CASHIER_ONLINE_UNPAID_LIST') || '[]'); }
    catch (e) { return []; }
}

function cashier_saveOnlineUnpaidOrders(list) {
    localStorage.setItem('CASHIER_ONLINE_UNPAID_LIST', JSON.stringify(list));
}

function cashier_loadTotalCacheMap() {
    try { return JSON.parse(localStorage.getItem('CASHIER_TOTAL_CACHE_MAP') || '{}'); }
    catch (e) { return {}; }
}

function cashier_saveTotalCacheMap(map) {
    localStorage.setItem('CASHIER_TOTAL_CACHE_MAP', JSON.stringify(map || {}));
}

function cashier_getLoadingUrl() {
    var ajaxUrl = 'loading';
    if (typeof window.cashier_site_url !== 'undefined' && window.cashier_site_url) {
        ajaxUrl = window.cashier_site_url + 'loading';
    } else {
        var sampleHref = $('a[href$="cashier"]').first().attr('href');
        if (sampleHref) {
            var baseUrl = sampleHref.replace(/cashier$/, '');
            ajaxUrl = baseUrl + 'loading';
        }
    }
    return ajaxUrl;
}

function cashier_getAllPendingOrders() {
    var newOffline = cashier_loadOfflineOrders();
    for (var i = 0; i < newOffline.length; i++) {
        if (typeof newOffline[i] === 'string') {
            try { newOffline[i] = JSON.parse(newOffline[i]); } catch (e) { }
        }
    }
    var cachedOnline = cashier_loadOnlineUnpaidOrders();
    for (var j = 0; j < cachedOnline.length; j++) {
        if (typeof cachedOnline[j] === 'string') {
            try { cachedOnline[j] = JSON.parse(cachedOnline[j]); } catch (e) { }
        }
    }

    // Deduplication: Map existing online tables
    var onlineMap = {};

    // 1. From Cached Data
    cachedOnline.forEach(function (o) {
        if (o && o.package_input) onlineMap[o.package_input] = true;
    });

    // 2. From DOM: tiles with span.check_duplicate only (skip nested img.tableImage)
    $('#loading_page .tableImage').not('.offline-card').filter(function () {
        return $(this).find('span.check_duplicate').length > 0;
    }).each(function () {
        var el = $(this);
        var possibleNumbers = [
            el.find('.table_number').text().trim(),
            el.find('.check_duplicate').attr('ref2') ? el.find('.check_duplicate').attr('ref2').split(',')[0].trim() : '',
            el.find('b').first().text().trim(),
            el.find('div').first().text().trim()
        ];

        var imgSrc = el.find('img[src*="/table/"]').attr('src');
        if (imgSrc) {
            var m = imgSrc.match(/\/table\/([^\/]+)\.jpg/i);
            if (m && m[1]) possibleNumbers.push(m[1].trim());
        }

        possibleNumbers.forEach(function (tNum) {
            if (tNum && !isNaN(tNum)) {
                onlineMap['dine--' + tNum] = true;
                onlineMap['dine_in--' + tNum] = true;
                onlineMap['togo--' + tNum] = true;
                onlineMap['delivery--' + tNum] = true;
            }
        });
    });

    var merged = [];
    cachedOnline.forEach(function (o) {
        merged.push(o);
    });

    newOffline.forEach(function (o) {
        if (o && o.package_input && onlineMap[o.package_input]) {
            return; // Duplicate found, skip
        }
        merged.push(o);
    });

    return merged;
}

// ─── Background Caching ──────────────────────────────────────────────────────

window.cashier_updateOfflineCache = function () {
    if (navigator.onLine) {
        var ajaxUrl = cashier_getLoadingUrl();
        $.ajax({
            url: ajaxUrl,
            type: 'post',
            data: { type: 'get_cashier_offline_unpaid_orders' },
            success: function (res) {
                try {
                    // If offline banner is showing and server responds, navigate back cleanly
                    if ($('#offline_indicator').is(':visible')) {
                        console.log('[Cashier Heartbeat] Server is back. Redirecting to cashier page...');
                        setTimeout(function () { cashier_navigate(); }, 500);
                        return;
                    }
                    var data = JSON.parse(res);
                    cashier_saveOnlineUnpaidOrders(data);
                    var totalMap = cashier_loadTotalCacheMap();
                    for (var di = 0; di < data.length; di++) {
                        var od = data[di];
                        if (!od) continue;
                        var sb = cashier_calcSubtotal(od);
                        var tt = sb + (sb * 0.0825);
                        if (od.time_id) totalMap[String(od.time_id)] = '$' + tt.toFixed(2);
                        if (od.orderId) totalMap[String(od.orderId)] = '$' + tt.toFixed(2);
                    }
                    cashier_saveTotalCacheMap(totalMap);
                    console.log('[Cashier Heartbeat] Online orders cached: ' + data.length);
                } catch (e) { }
            }
        });
    }
};

window.cashier_updateTableTotalCache = function () {
    if (!navigator.onLine) return;
    $.ajax({
        url: cashier_getLoadingUrl(),
        type: 'post',
        data: { type: 'loading_offline_data' },
        success: function (res) {
            try {
                var arr = JSON.parse(res);
                if (!arr || !arr.length) return;
                var totalMap = cashier_loadTotalCacheMap();
                for (var i = 0; i < arr.length; i++) {
                    var row = arr[i];
                    if (!row || !row.table_time) continue;
                    var tv = parseFloat(row.table_total);
                    if (!isNaN(tv)) totalMap[String(row.table_time)] = '$' + tv.toFixed(2);
                }
                cashier_saveTotalCacheMap(totalMap);
            } catch (e) { }
        }
    });
    $.ajax({
        url: cashier_getLoadingUrl(),
        type: 'post',
        data: { type: 'get_cashier_offline_unpaid_orders' },
        success: function (res2) {
            try {
                var rows = JSON.parse(res2);
                if (!rows || !rows.length) return;
                var totalMap2 = cashier_loadTotalCacheMap();
                for (var ri = 0; ri < rows.length; ri++) {
                    var ro = rows[ri];
                    if (!ro) continue;
                    var sb2 = 0;
                    if (ro.cart_key && ro.cart_value) {
                        for (var rj = 0; rj < ro.cart_key.length; rj++) {
                            var ps2 = ro.cart_key[rj].split(': ');
                            var pr2 = parseFloat(ps2[2]) || 0;
                            var qt2 = parseInt(ro.cart_value[rj]) || 1;
                            sb2 += pr2 * qt2;
                        }
                    }
                    var tt2 = sb2 + (sb2 * 0.0825);
                    if (ro.time_id) totalMap2[String(ro.time_id)] = '$' + tt2.toFixed(2);
                    if (ro.orderId) totalMap2[String(ro.orderId)] = '$' + tt2.toFixed(2);
                }
                cashier_saveTotalCacheMap(totalMap2);
            } catch (e2) { }
        }
    });
};

// Unified lightweight scheduler for online cache refresh
var cashier_lastOfflineCacheAt = 0;
var cashier_lastTotalCacheAt = 0;
function cashier_onlineRefreshTick(forceRun) {
    if (!navigator.onLine) return;
    if (typeof document !== 'undefined' && document.hidden) return;
    var now = Date.now();
    if (forceRun || (now - cashier_lastOfflineCacheAt) >= 30000) {
        cashier_lastOfflineCacheAt = now;
        cashier_updateOfflineCache();
    }
    if (forceRun || (now - cashier_lastTotalCacheAt) >= 15000) {
        cashier_lastTotalCacheAt = now;
        cashier_updateTableTotalCache();
    }
}
setTimeout(function () {
    cashier_onlineRefreshTick(true);
}, 1500);
setInterval(function () {
    cashier_onlineRefreshTick(false);
}, 5000);

// ─── Build a pretty item list from an order object ───────────────────────────

function cashier_buildItemLines(order) {
    var lines = '';
    if (order.cart_key && order.cart_value) {
        for (var i = 0; i < order.cart_key.length; i++) {
            // cart_key format: "code: name: price: color___group___guest"
            var parts = order.cart_key[i].split(': ');
            var name = parts[1] || order.cart_key[i];
            var price = parseFloat(parts[2]) || 0;
            var qty = parseInt(order.cart_value[i]) || 1;
            lines += "<tr><td style='width:12%'>" + qty + "</td><td style='width:60%'>" + name +
                "</td><td style='width:28%;text-align:right'>$" + (price * qty).toFixed(2) + "</td></tr>";
        }
    }
    return lines;
}

function cashier_calcSubtotal(order) {
    var sub = 0;
    if (order.cart_key && order.cart_value) {
        for (var i = 0; i < order.cart_key.length; i++) {
            var parts = order.cart_key[i].split(': ');
            var price = parseFloat(parts[2]) || 0;
            var qty = parseInt(order.cart_value[i]) || 1;
            sub += price * qty;
        }
    }
    return sub;
}

// ─── Render a single offline order card ─────────────────────────────────────

function renderOfflineOrderCard(order) {

    var tableNum = (order.package_input || '').split('--')[1] || 'OFF';
    var type = (order.package_input || '').split('--')[0] || 'offline';
    var isTogo = (type === 'togo');
    var oid = order.orderId || (order.timestamp || Math.random().toString(36));
    var oidSafe = oid.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    var typeUpper = type.toUpperCase();
    var typeKey = (type === 'dine' || type === 'dine_in') ? tableNum : type;
    var imageBase = (typeof window.cashier_site_url !== 'undefined' && window.cashier_site_url) ? (window.cashier_site_url + "assets/images/table/") : "assets/images/table/";
    var tableImage = "<img style='padding-bottom:8px;' src='" + imageBase + typeKey + ".jpg' class='img-circle' width='70' height='70' onerror=\"this.style.display='none'\" />";

    var items = '';
    var tipSafe = "Offline order";
    var sub = 0;
    if (order.cart_key && order.cart_value) {
        var len = order.cart_key.length;
        var limit = Math.min(len, 3);
        var tipLines = [];

        for (var i = 0; i < len; i++) {
            var itemName = (order.cart_key[i].split(': ')[1] || order.cart_key[i]);

            if (i < limit)
                items += "<div style='font-size:0.68em; width:155px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0 auto; line-height:1.25;'>" + order.cart_value[i] + " x " + itemName + "</div>";

            tipLines.push(order.cart_value[i] + " x " + itemName);
        }


        if (len > limit) {
            items += "<div style='font-size:0.82em; width:155px; font-weight:bold; color:#555; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:2px auto 0 auto;'>and more...</div>";

        }
        for (var j = 0; j < order.cart_key.length; j++) {
            var ps = order.cart_key[j].split(': ');
            var pr = parseFloat(ps[2]) || 0;
            var qt = parseInt(order.cart_value[j]) || 1;
            sub += pr * qt;
        }
        var tipHtml = tipLines.join('<br>') + "<br><br><b>Total: $" + (sub + (sub * 0.0825)).toFixed(2) + "</b>";
        tipHtml = `<div style="font-size:0.58em">${tipHtml}</div>`
        tipSafe = tipHtml.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    var total = sub + (sub * 0.0825);
    var totalHtml = "<div style='font-size:1.05em; font-weight:bold; color:#c9302c; margin-top:4px; margin-bottom:6px;'>$" + total.toFixed(2) + "</div>";

    var payBtn = "<div class='online-view-pay-wrap'><button class='btn btn-warning btn-sm cashier-view-pay-btn' onclick=\"openOfflineOrder('" + oidSafe + "')\">View / Pay</button></div>";

    return "<div class='tableImage offline-card' data-offline-oid='" + oidSafe + "' data-toggle='tooltip' data-placement='right' data-html='true' title='" + tipSafe + "' style='position:relative; width:230px; height:260px; background:#fff; border:1px solid #e5e5e5; padding:7px 5px 5px 5px; box-sizing:border-box; display:flex; flex-direction:column; align-items:center; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.08); margin:8px;'>" +
        "<div style='margin-top:6px;'>" + tableImage + "</div>" +
        "<div style='font-size:" + (isTogo ? "0.72em" : "1.4em") + ";font-weight:bold;color:#222;line-height:1.05;margin-top:1px;margin-bottom:4px; width:155px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>" + tableNum + "</div>" +
        "<div style='font-size:0.86em;color:#007bff;font-weight:bold;margin-bottom:6px;'>" + typeUpper + "</div>" +
        "<div style='height:92px; width:100%; overflow:hidden; margin-top:4px;'>" +
        items +
        "</div>" +
        totalHtml +
        payBtn +
        "</div>";
}

// ─── Render all offline orders group ─────────────────────────────────────────

function renderOfflineOrdersGroup(offlineOrders) {
    if (!offlineOrders || offlineOrders.length === 0) return '';
    var html = "<div class='offline-orders-group' style='clear:both;width:100%;margin-top:30px;'>";
    html += "<h3 style='color:#dc3545;text-align:left;margin-bottom:10px;'>&#128683; Offline Orders (" + offlineOrders.length + ")</h3>";
    offlineOrders.forEach(function (orderData) {
        try {
            var order = (typeof orderData === 'string') ? JSON.parse(orderData) : orderData;
            html += renderOfflineOrderCard(order);
        } catch (e) { }
    });
    html += '</div>';
    return html;
}

// ─── Display logic ────────────────────────────────────────────────────────────

function displayAllOrdersWithOffline() {
    var offlineOrders = cashier_loadOfflineOrders();
    $('#loading_page .offline-orders-group').remove();
    var html = renderOfflineOrdersGroup(offlineOrders);
    if (html) $('#loading_page').append(html);
}

var lastOfflineOrderCount = -1;

window.cashier_onOfflinePollTick = function () {
    if (navigator.onLine || $('#offlinePayModal').length > 0) return;
    var currentCount = cashier_getAllPendingOrders().length;
    if (lastOfflineOrderCount === -1 || currentCount !== lastOfflineOrderCount) {
        lastOfflineOrderCount = currentCount;
        displayOfflineOrdersOnly();
    }
};

window.closeOnlinePayModal = function () {
    $('#onlinePayModal').remove();
};

window.confirmOnlineOrderPay = function (timeId, method) {
    window.closeOnlinePayModal();
    main_id = String(timeId);
    var hit = $('#loading_page .check_duplicate[ref="' + main_id + '"]').first();
    main_element = hit.length ? hit[0] : null;
    keyList = [];
    discount_price = 0;
    discount_type = 'percent';
    methodType = method;
    if (methodType == "credit") {
        changeAmount();
    } else {
        done_payment();
    }
    return false;
};

window.openOnlineOrderPay = function (timeId) {
    if (!navigator.onLine) {
        var onlineList = cashier_loadOnlineUnpaidOrders();
        var mapOrder = (window.cashier_onlineOrderCacheByTime || {})[String(timeId)];
        var hitOrder = null;
        if (mapOrder) {
            hitOrder = mapOrder;
        }
        for (var i = 0; i < onlineList.length; i++) {
            if (hitOrder) break;
            var oo = (typeof onlineList[i] === 'string') ? JSON.parse(onlineList[i]) : onlineList[i];
            if (!oo) continue;
            if (String(oo.time_id || '') === String(timeId) || String(oo.orderId || '') === ('online_' + String(timeId))) {
                hitOrder = oo;
                break;
            }
        }
        if (hitOrder) {
            window.closeOnlinePayModal();
            var tableNum = (hitOrder.package_input || '').split('--')[1] || String(timeId);
            var type = (hitOrder.package_input || '').split('--')[0] || 'dine';
            var itemRows = cashier_buildItemLines(hitOrder);
            var sub = cashier_calcSubtotal(hitOrder);
            var tax = 0.0825;
            var taxAmt = sub * tax;
            var total = sub + taxAmt;
            var offlineHtml =
                "<div id='onlinePayModal' style='position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:9999;display:flex;align-items:center;justify-content:flex-end;padding-right:35px;'>" +
                "<div style='background:#fff;border-radius:12px;padding:24px;min-width:340px;max-width:500px;width:90%;box-shadow:0 8px 32px rgba(0,0,0,0.3);'>" +
                "<div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;'>" +
                "<h4 style='margin:0;color:#333;'>Online Order - " + type.toUpperCase() + " " + tableNum + "</h4>" +
                "<button onclick='closeOnlinePayModal()' style='background:none;border:none;font-size:1.5em;cursor:pointer;color:#888;'>&times;</button>" +
                "</div>" +
                "<table style='width:100%;border-collapse:collapse;margin-bottom:10px;font-size:0.95em;'>" +
                "<thead><tr style='border-bottom:1px solid #ccc;'><th style='text-align:left;width:12%;'>Qty</th><th style='text-align:left;'>Item</th><th style='text-align:right;'>Price</th></tr></thead>" +
                "<tbody>" + itemRows + "</tbody>" +
                "</table>" +
                "<div style='text-align:right;font-size:1em;line-height:1.8;border-top:1px solid #eee;padding-top:8px;'>" +
                "<div>Subtotal: <b>$" + sub.toFixed(2) + "</b></div>" +
                "<div>Tax (8.25%): <b>$" + taxAmt.toFixed(2) + "</b></div>" +
                "<div style='font-size:1.2em;color:#dc3545;'>Total: <b>$" + total.toFixed(2) + "</b></div>" +
                "</div>" +
                "<div style='margin-top:14px;text-align:center;'>" +
                "<p style='margin-bottom:8px;font-weight:bold;'>Select Payment Method:</p>" +
                "<button class='btn btn-primary' style='margin:5px;min-width:110px;' onclick=\"payOfflineCachedOnlineOrder('" + String(timeId) + "', 'credit')\">&#128179; Credit</button>" +
                "<button class='btn btn-warning' style='margin:5px;min-width:110px;' onclick=\"payOfflineCachedOnlineOrder('" + String(timeId) + "', 'cash')\">&#128181; Cash</button>" +
                "<br><button class='btn btn-default' style='margin-top:10px;' onclick='closeOnlinePayModal()'>Cancel</button>" +
                "</div>" +
                "</div></div>";
            $('body').append(offlineHtml);
            return false;
        }
    }
    window.closeOnlinePayModal();
    var html =
        "<div id='onlinePayModal' style='position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.55);z-index:9999;display:flex;align-items:center;justify-content:flex-end;padding-right:35px;'>" +
        "<div style='background:#fff;border-radius:12px;padding:18px 20px;min-width:280px;max-width:340px;width:90%;box-shadow:0 8px 32px rgba(0,0,0,0.3);'>" +
        "<div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;'>" +
        "<h4 style='margin:0;color:#333;'>Online Order - " + String(timeId) + "</h4>" +
        "<button onclick='closeOnlinePayModal()' style='background:none;border:none;font-size:1.4em;cursor:pointer;color:#888;'>&times;</button>" +
        "</div>" +
        "<div style='text-align:center;padding:6px 0 2px 0;font-weight:bold;'>Select Payment Method:</div>" +
        "<div style='text-align:center;margin-top:10px;'>" +
        "<button class='btn btn-primary' style='margin:4px;min-width:105px;' onclick=\"confirmOnlineOrderPay('" + String(timeId) + "', 'credit')\">&#128179; Credit</button>" +
        "<button class='btn btn-warning' style='margin:4px;min-width:105px;' onclick=\"confirmOnlineOrderPay('" + String(timeId) + "', 'cash')\">&#128181; Cash</button>" +
        "</div>" +
        "<div style='text-align:center;margin-top:10px;'><button class='btn btn-default' onclick='closeOnlinePayModal()'>Cancel</button></div>" +
        "</div></div>";
    $('body').append(html);
    return false;
};

window.payOfflineCachedOnlineOrder = function (timeId, method) {
    var list = cashier_loadOnlineUnpaidOrders();
    var order = null;
    var idx = -1;
    for (var i = 0; i < list.length; i++) {
        var oo = (typeof list[i] === 'string') ? JSON.parse(list[i]) : list[i];
        if (!oo) continue;
        if (String(oo.time_id || '') === String(timeId) || String(oo.orderId || '') === ('online_' + String(timeId))) {
            order = oo;
            idx = i;
            break;
        }
    }
    if (!order || idx < 0) {
        alert('Order not found: ' + String(timeId));
        return;
    }
    order.paid = true;
    order.paid_method = method;
    order.paid_at = new Date().toISOString();
    var paidList = cashier_loadPaidList();
    paidList.push(JSON.stringify(order));
    cashier_savePaidList(paidList);
    list.splice(idx, 1);
    cashier_saveOnlineUnpaidOrders(list);
    $('#loading_page .check_duplicate[ref="' + String(timeId) + '"]').closest('.tableImage').remove();
    window.closeOnlinePayModal();
    if (!navigator.onLine) $('#offline_indicator').show();
    alert('Payment recorded offline. Will sync to server when internet returns.');
};

window.cashier_enhanceOnlineCards = function () {
    if (!window.cashier_onlineOrderCacheByTime) {
        window.cashier_onlineOrderCacheByTime = {};
    }
    var _cachedList = cashier_loadOnlineUnpaidOrders();
    for (var c = 0; c < _cachedList.length; c++) {
        var co = (typeof _cachedList[c] === 'string') ? JSON.parse(_cachedList[c]) : _cachedList[c];
        if (!co) continue;
        if (co.time_id) window.cashier_onlineOrderCacheByTime[String(co.time_id)] = co;
        if (co.orderId) window.cashier_onlineOrderCacheByTime[String(co.orderId)] = co;
    }
    var _getAmountForCard = function (card, tid) {
        var amount = '';
        var oo = window.cashier_onlineOrderCacheByTime[String(tid)] || window.cashier_onlineOrderCacheByTime['online_' + String(tid)];
        if (oo) {
            var sub = cashier_calcSubtotal(oo);
            var total = sub + (sub * 0.0825);
            amount = '$' + total.toFixed(2);
        }
        if (!amount) {
            var totalMap = cashier_loadTotalCacheMap();
            amount = totalMap[String(tid)] || totalMap['online_' + String(tid)] || '';
        }
        if (!amount) {
            try {
                var dh = localStorage.getItem("dataHash");
                if (dh) {
                    var arr = JSON.parse(dh);
                    if (arr && arr.length) {
                        for (var hi = 0; hi < arr.length; hi++) {
                            if (String(arr[hi].table_time) === String(tid)) {
                                var tv = parseFloat(arr[hi].table_total);
                                if (!isNaN(tv)) {
                                    amount = '$' + tv.toFixed(2);
                                }
                                break;
                            }
                        }
                    }
                }
            } catch (eh) { }
        }
        if (!amount) {
            var visibleAmount = card.find("b,span,div").filter(function () {
                var t = $(this).text().trim();
                return /^\$[0-9]/.test(t);
            }).first().text().trim();
            if (visibleAmount) amount = visibleAmount;
        }
        if (!amount) {
            var titleAttr = card.find("[data-toggle='tooltip']").first().attr('title') || '';
            var mmAmount = titleAttr.replace(/,/g, '').match(/\$[0-9]+(?:\.[0-9]{1,2})?/);
            if (mmAmount && mmAmount[0]) amount = mmAmount[0];
        }
        return amount;
    };
    var _upsertTotal = function (card, amount) {
        if (!amount) return;
        var isTogoCard = card.hasClass('cashier-togo-card') || card.find("img[src*='/table/togo.jpg']").length > 0 || card.text().indexOf('To:') > -1;
        var nativeAmount = card.find("span,div,b").filter(function () {
            var t = $(this).text().trim();
            if (!/^\$[0-9]/.test(t)) return false;
            if ($(this).hasClass('cashier-order-total-tab')) return false;
            return true;
        }).first();
        if (isTogoCard) {
            card.find('.cashier-order-total-tab').remove();
            if (nativeAmount.length) {
                nativeAmount.addClass('cashier-native-total');
                nativeAmount.addClass('cashier-togo-total-clean');
            }
            return;
        }
        if (nativeAmount.length) {
            nativeAmount.addClass('cashier-native-total');
            nativeAmount.removeClass('cashier-togo-total-clean');
            card.find('.cashier-order-total-tab').remove();
            return;
        }
        if (card.find('.cashier-order-total-tab').length < 1) {
            var anchor = card.find("span.timing_count").first();
            if (anchor.length) {
                anchor.before("<div class='cashier-order-total-tab' style='font-size:1.2em; font-weight:bold; color:#c9302c; margin-top:6px; margin-bottom:4px; text-align:center; background:#fff; width:110px; margin-left:auto; margin-right:auto;'>" + amount + "</div>");
            } else {
                card.append("<div class='cashier-order-total-tab' style='font-size:1.2em; font-weight:bold; color:#c9302c; margin-top:6px; margin-bottom:4px; text-align:center; background:#fff; width:110px; margin-left:auto; margin-right:auto;'>" + amount + "</div>");
            }
        } else {
            card.find('.cashier-order-total-tab').text(amount);
        }
    }
    $('#loading_page > .tableImage').not('.offline-card').each(function () {
        var card = $(this);
        var togoCard = card.find("img[src*='/table/togo.jpg']").length > 0 || card.text().indexOf('To:') > -1;
        if (togoCard) card.addClass('cashier-togo-card');
        else card.removeClass('cashier-togo-card');
        var tidFromCard = card.find('.check_duplicate').attr('ref') || '';
        var amountByCardId = _getAmountForCard(card, tidFromCard);
        _upsertTotal(card, amountByCardId);
        var payLink = card.find("a[onclick*='ask_payment_way(this,'],a[onclick*='ask_payment_delivery(this,'],a[data-cashier-original-onclick]").first();
        if (!payLink.length) return;
        var onclickRaw = payLink.attr('data-cashier-original-onclick') || payLink.attr('onclick') || '';
        var mmt = onclickRaw.match(/ask_payment_(?:way|delivery)\(this,\s*([0-9]+)/);
        var tid0 = (mmt && mmt[1]) ? mmt[1] : '';
        var amount0 = _getAmountForCard(card, tid0);
        _upsertTotal(card, amount0);
        card.find('.cashier-order-total-tab').filter(function () {
            return $(this).text().trim().length < 1;
        }).remove();
        card.find('.cashier-native-total').filter(function () {
            return !/^\$[0-9]/.test($(this).text().trim());
        }).removeClass('cashier-native-total cashier-togo-total-clean');
        if (navigator.onLine) {
            var oriOnclick = payLink.attr('data-cashier-original-onclick');
            var oriText = payLink.attr('data-cashier-original-text') || 'Make Payment';
            if (oriOnclick) {
                payLink.attr('onclick', oriOnclick);
                payLink.attr('href', '#');
                payLink.text(oriText);
                payLink.removeClass('btn btn-warning btn-sm cashier-view-pay-btn');
                payLink.parent().removeClass('online-view-pay-wrap');
            }
            card.find("a[onclick*='printOrder'],a[onclick*='printForKitchen'],.kitchen_print,img.tableImage").show();
            return;
        }
        var onclickAttr = payLink.attr('data-cashier-original-onclick') || payLink.attr('onclick') || '';
        var mm = onclickAttr.match(/ask_payment_(?:way|delivery)\(this,\s*([0-9]+)/);
        if (!mm || !mm[1]) return;
        var tid = mm[1];
        if (!payLink.attr('data-cashier-original-onclick')) {
            payLink.attr('data-cashier-original-onclick', onclickAttr);
        }
        if (!payLink.attr('data-cashier-original-text')) {
            payLink.attr('data-cashier-original-text', payLink.text());
        }
        payLink.attr('onclick', "return openOnlineOrderPay('" + tid + "')");
        payLink.text('View / Pay');
        payLink.removeAttr('href');
        payLink.addClass('btn btn-warning btn-sm cashier-view-pay-btn');
        var wrap = payLink.parent();
        wrap.addClass('online-view-pay-wrap');
        var arrow = card.find("img.tableImage").first();
        if (arrow.length) {
            wrap.insertAfter(arrow);
        }
        card.find("a[onclick*='printOrder'],a[onclick*='printForKitchen'],.kitchen_print,img.tableImage").hide();
    });
};

// ─── Open offline order – payment modal (orderId-based) ──────────────────────

window.openOfflineOrder = function (orderId) {
    var allPending = cashier_getAllPendingOrders();
    var order = null;
    for (var i = 0; i < allPending.length; i++) {
        var o = (typeof allPending[i] === 'string') ? JSON.parse(allPending[i]) : allPending[i];
        if (o.orderId === orderId) { order = o; break; }
    }
    if (!order) { alert('Order not found: ' + orderId); return; }

    var tableNum = (order.package_input || '').split('--')[1] || 'N/A';
    var type = (order.package_input || '').split('--')[0] || 'offline';
    var itemRows = cashier_buildItemLines(order);
    var sub = cashier_calcSubtotal(order);
    var tax = 0.0825;
    var taxAmt = sub * tax;
    var total = sub + taxAmt;
    var oidSafe = orderId.replace(/"/g, '&quot;').replace(/'/g, '&#39;');

    var modalHtml =
        "<div id='offlinePayModal' style='position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:9999;display:flex;align-items:center;justify-content:center;'>" +
        "<div style='background:#fff;border-radius:12px;padding:24px;min-width:340px;max-width:500px;width:90%;box-shadow:0 8px 32px rgba(0,0,0,0.3);'>" +
        "<div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;'>" +
        "<h4 style='margin:0;color:#333;'>&#128683; Offline Order – " + type.toUpperCase() + " " + tableNum + "</h4>" +
        "<button onclick='closeOfflinePayModal()' style='background:none;border:none;font-size:1.5em;cursor:pointer;color:#888;'>&times;</button>" +
        "</div>" +
        "<table style='width:100%;border-collapse:collapse;margin-bottom:10px;font-size:0.95em;'>" +
        "<thead><tr style='border-bottom:1px solid #ccc;'><th style='text-align:left;width:12%;'>Qty</th><th style='text-align:left;'>Item</th><th style='text-align:right;'>Price</th></tr></thead>" +
        "<tbody>" + itemRows + "</tbody>" +
        "</table>" +
        "<div style='text-align:right;font-size:1em;line-height:1.8;border-top:1px solid #eee;padding-top:8px;'>" +
        "<div>Subtotal: <b>$" + sub.toFixed(2) + "</b></div>" +
        "<div>Tax (8.25%): <b>$" + taxAmt.toFixed(2) + "</b></div>" +
        "<div style='font-size:1.2em;color:#dc3545;'>Total: <b>$" + total.toFixed(2) + "</b></div>" +
        "</div>" +
        "<div style='margin-top:14px;text-align:center;'>" +
        "<p style='margin-bottom:8px;font-weight:bold;'>Select Payment Method:</p>" +
        "<button class='btn btn-primary' style='margin:5px;min-width:110px;' onclick=\"payOfflineOrder('" + oidSafe + "', 'credit')\">&#128179; Credit</button>" +
        "<button class='btn btn-warning' style='margin:5px;min-width:110px;' onclick=\"payOfflineOrder('" + oidSafe + "', 'cash')\">&#128181; Cash</button>" +
        "<br><button class='btn btn-default' style='margin-top:10px;' onclick='closeOfflinePayModal()'>Cancel</button>" +
        "</div>" +
        "</div></div>";

    $('body').append(modalHtml);
};

window.closeOfflinePayModal = function () {
    $('#offlinePayModal').remove();
};

// ─── Pay an offline order (orderId-based) ────────────────────────────────────

window.payOfflineOrder = function (orderId, method) {
    var newOffline = cashier_loadOfflineOrders();
    var cachedOnline = cashier_loadOnlineUnpaidOrders();

    var order = null;
    var foundIn = null; // 'new' or 'cached'
    var foundIdx = -1;

    for (var i = 0; i < newOffline.length; i++) {
        var o = (typeof newOffline[i] === 'string') ? JSON.parse(newOffline[i]) : newOffline[i];
        if (o.orderId === orderId) { order = o; foundIn = 'new'; foundIdx = i; break; }
    }
    if (!order) {
        for (var j = 0; j < cachedOnline.length; j++) {
            var o2 = (typeof cachedOnline[j] === 'string') ? JSON.parse(cachedOnline[j]) : cachedOnline[j];
            if (o2.orderId === orderId) { order = o2; foundIn = 'cached'; foundIdx = j; break; }
        }
    }

    if (!order) { alert('Order not found: ' + orderId); return; }

    // Mark as paid
    order.paid = true;
    order.paid_method = method;
    order.paid_at = new Date().toISOString();

    // Add to paid list
    var paidList = cashier_loadPaidList();
    paidList.push(JSON.stringify(order));
    cashier_savePaidList(paidList);

    // Remove from the correct source
    if (foundIn === 'new') {
        newOffline.splice(foundIdx, 1);
        cashier_saveOfflineOrders(newOffline);
    } else {
        cachedOnline.splice(foundIdx, 1);
        cashier_saveOnlineUnpaidOrders(cachedOnline);
    }

    closeOfflinePayModal();
    displayOfflineOrdersOnly();

    alert('Payment recorded offline. Will sync to server when internet returns.');
};

// ─── Sync paid orders to server (two-step: save_cart → update_pay_a_part) ────

var cashier_syncInProgress = false;

// Convert cart_key/cart_value arrays from order object to legacy format for save_cart
function cashier_buildLegacyCart(order) {
    if (order.cart_key && order.cart_value) {
        return { cart_key: order.cart_key, cart_value: order.cart_value };
    }
    return { cart_key: [], cart_value: [] };
}

window.cashier_syncPaidOrders = function () {
    var paidList = cashier_loadPaidList();
    if (paidList.length === 0 || cashier_syncInProgress) return;

    var baseUrl = '';
    if (typeof window.cashier_site_url !== 'undefined' && window.cashier_site_url) {
        baseUrl = window.cashier_site_url;
    } else if (typeof site_url !== 'undefined' && site_url) {
        baseUrl = site_url;
    }
    if (!baseUrl) {
        console.warn('[Cashier Offline] No base URL; skip paid sync');
        return;
    }

    cashier_syncInProgress = true;
    var toSync = paidList.slice();
    var done = 0;
    var failed = 0;

    function markPaid(timeId, method, originalStr, idx) {
        var mt = (method === 'cash' || method === 'credit') ? method : 'credit';
        $.ajax({
            url: baseUrl + 'loading',
            type: 'post',
            data: {
                type: 'update_pay_a_part',
                itemList: String(timeId),
                discount_price: 0,
                discount_type: 'percent',
                methodType: mt
            },
            success: function () {
                var current = cashier_loadPaidList();
                var pos = current.indexOf(originalStr);
                if (pos > -1) current.splice(pos, 1);
                cashier_savePaidList(current);
                done++;
                setTimeout(function () { processNext(idx + 1); }, 400);
            },
            error: function () {
                failed++;
                setTimeout(function () { processNext(idx + 1); }, 400);
            }
        });
    }

    function resolveServerTimeIdThenMarkPaid(order, method, originalStr, idx) {
        $.ajax({
            url: baseUrl + 'loading',
            type: 'post',
            data: { type: 'get_cashier_offline_unpaid_orders' },
            success: function (res) {
                var tid = null;
                try {
                    var list = JSON.parse(res);
                    var pkg = (order.package_input || '').trim();
                    for (var k = 0; k < list.length; k++) {
                        if (list[k].package_input === pkg) {
                            tid = list[k].time_id;
                            break;
                        }
                    }
                } catch (e2) { }
                if (tid) {
                    console.log('[Cashier Offline] save_cart duplicate; paying existing time_id:', tid);
                    markPaid(tid, method, originalStr, idx);
                } else {
                    console.log('[Cashier Offline] Could not resolve server order for paid sync; will retry later');
                    failed++;
                    setTimeout(function () { processNext(idx + 1); }, 400);
                }
            },
            error: function () {
                failed++;
                setTimeout(function () { processNext(idx + 1); }, 400);
            }
        });
    }

    function processNext(i) {
        if (i >= toSync.length) {
            cashier_syncInProgress = false;
            if (done > 0) {
                console.log('[Cashier Offline] Synced ' + done + ' paid order(s). Failed: ' + failed);
                setTimeout(function () { cashier_navigate(); }, 1000);
            }
            return;
        }

        try {
            var order = JSON.parse(toSync[i]);
            var legacy = cashier_buildLegacyCart(order);
            var method = order.paid_method || 'cash';

            if (order.time_id) {
                markPaid(order.time_id, method, toSync[i], i);
                return;
            }

            $.ajax({
                url: baseUrl + 'loading',
                type: 'post',
                data: {
                    type: 'save_cart',
                    cart_key: legacy.cart_key,
                    cart_value: legacy.cart_value,
                    cart_combo: JSON.stringify(order.cart_combo || []),
                    addon: order.addon || '',
                    note_delimiter: order.note_delimiter || '',
                    package_input: order.package_input || '',
                    print_to_kit: 0,
                    user_nickname: order.user_nickname || '',
                    hold_position_list: ''
                },
                success: function (rid) {
                    var t = (rid === null || rid === undefined) ? '' : String(rid).trim();
                    if (t === 'redo' || t.indexOf('no_create') > -1) {
                        failed++;
                        setTimeout(function () { processNext(i + 1); }, 400);
                        return;
                    }
                    if (!t || t === '0' || t.indexOf('invalid') > -1) {
                        resolveServerTimeIdThenMarkPaid(order, method, toSync[i], i);
                        return;
                    }
                    markPaid(t, method, toSync[i], i);
                },
                error: function () {
                    failed++;
                    setTimeout(function () { processNext(i + 1); }, 400);
                }
            });
        } catch (e) {
            failed++;
            processNext(i + 1);
        }
    }

    processNext(0);
};

// Queue full payment for an on-screen table (time id) when cashier is offline — sync via cashier_syncPaidOrders
window.cashier_queueOfflineTablePayment = function (timeId, methodType) {
    var tid = String(timeId);
    var pm = (methodType === 'cash' || methodType === 'credit') ? methodType : 'cash';
    var stub = {
        orderId: 'online_pay_' + tid,
        time_id: tid,
        cart_key: [],
        cart_value: [],
        cart_combo: [],
        addon: '',
        note_delimiter: '',
        package_input: '',
        user_nickname: '',
        paid: true,
        paid_method: pm,
        paid_at: new Date().toISOString(),
        offline_table_pay: true
    };
    var pl = cashier_loadPaidList();
    pl.push(JSON.stringify(stub));
    cashier_savePaidList(pl);
    console.log('[Cashier Offline] Queued table payment for time_id', tid, pm);
};

// ─── Central navigation helper ───────────────────────────────────────────────

function cashier_navigate() {
    var url = (typeof window.cashier_site_url !== 'undefined') ?
        window.cashier_site_url + 'cashier' :
        window.location.href;
    console.log('[Cashier Nav] Navigating to: ' + url);
    window.location.assign(url);
}

// ─── Online/offline event listeners ──────────────────────────────────────────

window.addEventListener('offline', function () {
    $('#offline_indicator').show();
    displayOfflineOrdersOnly();
    if (typeof window.cashier_engine_startOfflinePolling === 'function') {
        window.cashier_engine_startOfflinePolling();
    }
    if (typeof cashier_enhanceOnlineCards === 'function') {
        cashier_enhanceOnlineCards();
    }
});

window.addEventListener('online', function () {
    if (typeof window.cashier_engine_stopOfflinePolling === 'function') {
        window.cashier_engine_stopOfflinePolling();
    }
    if (typeof cashier_enhanceOnlineCards === 'function') {
        cashier_enhanceOnlineCards();
    }
});

window.addEventListener('storage', function (e) {
    if (e.key !== 'ORDER_OFFLINE_LIST' || typeof displayOfflineOrdersOnly !== 'function') return;
    if (!navigator.onLine) {
        $('#offline_indicator').show();
        displayOfflineOrdersOnly();
    }
});

// ─── Initial page load ────────────────────────────────────────────────────────

if (!navigator.onLine) {
    $('#offline_indicator').show();
    displayOfflineOrdersOnly();
    if (typeof window.cashier_engine_startOfflinePolling === 'function') {
        window.cashier_engine_startOfflinePolling();
    }
    if (typeof cashier_enhanceOnlineCards === 'function') {
        cashier_enhanceOnlineCards();
    }
} else {
    $('#offline_indicator').hide();
    displayAllOrdersWithOffline();
    // If we just reloaded or loaded the page and we are online, 
    // check if there are any offline-paid orders that need syncing.
    setTimeout(function () {
        if (typeof cashier_syncPaidOrders === 'function') {
            cashier_syncPaidOrders();
        }
    }, 2000);
}

setTimeout(function () {
    if (typeof cashier_enhanceOnlineCards === 'function') {
        cashier_enhanceOnlineCards();
    }
}, 1200);