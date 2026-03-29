console.log('[Cashier Offline] cashier.js loaded v2.0 (orderId-based)');

// ─── localStorage helpers ────────────────────────────────────────────────────

function cashier_loadOfflineOrders() {
	try { return JSON.parse(localStorage.getItem('ORDER_OFFLINE_LIST') || '[]'); }
	catch(e) { return []; }
}

function cashier_saveOfflineOrders(list) {
	localStorage.setItem('ORDER_OFFLINE_LIST', JSON.stringify(list));
}

function cashier_loadPaidList() {
	try { return JSON.parse(localStorage.getItem('CASHIER_OFFLINE_PAID_LIST') || '[]'); }
	catch(e) { return []; }
}

function cashier_savePaidList(list) {
	localStorage.setItem('CASHIER_OFFLINE_PAID_LIST', JSON.stringify(list));
}

function cashier_loadOnlineUnpaidOrders() {
	try { return JSON.parse(localStorage.getItem('CASHIER_ONLINE_UNPAID_LIST') || '[]'); }
	catch(e) { return []; }
}

function cashier_saveOnlineUnpaidOrders(list) {
	localStorage.setItem('CASHIER_ONLINE_UNPAID_LIST', JSON.stringify(list));
}

function cashier_getAllPendingOrders() {
    var newOffline = cashier_loadOfflineOrders();
    for(var i=0; i<newOffline.length; i++) {
        if (typeof newOffline[i] === 'string') {
            try { newOffline[i] = JSON.parse(newOffline[i]); } catch(e) {}
        }
    }
    var cachedOnline = cashier_loadOnlineUnpaidOrders();
    for(var j=0; j<cachedOnline.length; j++) {
        if (typeof cachedOnline[j] === 'string') {
            try { cachedOnline[j] = JSON.parse(cachedOnline[j]); } catch(e) {}
        }
    }

    // Deduplication: Map existing online tables
    var onlineMap = {};
    
    // 1. From Cached Data
    cachedOnline.forEach(function(o) {
        if (o && o.package_input) onlineMap[o.package_input] = true;
    });

    // 2. From DOM: tiles with span.check_duplicate only (skip nested img.tableImage)
    $('#loading_page .tableImage').not('.offline-card').filter(function() {
        return $(this).find('span.check_duplicate').length > 0;
    }).each(function() {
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
    cachedOnline.forEach(function(o) {
        merged.push(o);
    });

    newOffline.forEach(function(o) {
        if (o && o.package_input && onlineMap[o.package_input]) {
            return; // Duplicate found, skip
        }
        merged.push(o);
    });
    
    return merged;
}

// ─── Background Caching ──────────────────────────────────────────────────────

window.cashier_updateOfflineCache = function() {
    if (navigator.onLine) {
        var ajaxUrl = 'loading';
        // Extract base url from an existing link that ends in "/cashier" or just "cashier"
        var sampleHref = $('a[href$="cashier"]').first().attr('href');
        if (sampleHref) {
            var baseUrl = sampleHref.replace(/cashier$/, '');
            ajaxUrl = baseUrl + 'loading';
        }
        $.ajax({
            url: ajaxUrl,
            type: 'post',
            data: { type: 'get_cashier_offline_unpaid_orders' },
            success: function(res) {
                try {
                    // If offline banner is showing and server responds, navigate back cleanly
                    if ($('#offline_indicator').is(':visible')) {
                        console.log('[Cashier Heartbeat] Server is back. Redirecting to cashier page...');
                        setTimeout(function() { cashier_navigate(); }, 500);
                        return;
                    }
                    var data = JSON.parse(res);
                    cashier_saveOnlineUnpaidOrders(data);
                    console.log('[Cashier Heartbeat] Online orders cached: ' + data.length);
                } catch(e) {}
            }
        });
    }
};

// Every 30 seconds when online, fetch active unpaid orders
setInterval(function() {
    cashier_updateOfflineCache();
}, 30000);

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
	var oid = order.orderId || (order.timestamp || Math.random().toString(36));
	var oidSafe = oid.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
	
	var items = '';
	if (order.cart_key && order.cart_value) {
		var len = order.cart_key.length;
		var limit = Math.min(len, 2);
		for (var i = 0; i < limit; i++) {
			var itemName = (order.cart_key[i].split(': ')[1] || order.cart_key[i]);
			items += "<div style='font-size:0.85em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>" + order.cart_value[i] + " x " + itemName + "</div>";
		}
		if (len > 2) {
			items += "<div style='font-size:0.8em; font-style:italic; color:#666;'>and more...</div>";
		}
	}
	
	var note = order.note_delimiter ? "<div style='font-size:0.8em;color:#b00; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>" + order.note_delimiter + "</div>" : '';
	var timeStr = order.timestamp ? new Date(order.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : '';
	var serverStr = order.user_nickname ? order.user_nickname : 'Unknown';
	var serverAndTime = "<div style='font-size:0.75em;color:#555; margin-top:2px;'>By: " + serverStr + (timeStr ? " - " + timeStr : "") + "</div>";
	
	var badge = "<div style='position:absolute;top:2px;right:2px;background:#dc3545;color:white;padding:1px 4px;border-radius:4px;font-size:0.75em;font-weight:bold;z-index:2;'>OFFLINE</div>";
	var payBtn = "<div style='margin-top:auto;'><button class='btn btn-warning btn-sm' style='padding:2px 8px; font-weight:bold; font-size:0.85em;' onclick=\"openOfflineOrder('" + oidSafe + "')\">View / Pay</button></div>";

	return "<div class='tableImage offline-card' data-offline-oid='" + oidSafe + "' style='position:relative; width:135px; height:185px; background:#fffbe6; border:2px solid #dc3545; padding:5px; box-sizing:border-box; display:flex; flex-direction:column; align-items:center; text-align:center; box-shadow:0 2px 4px rgba(0,0,0,0.1); margin:8px;'>" +
		badge +
		"<div style='font-size:3em;font-weight:bold;color:#333;line-height:1;margin-top:12px;margin-bottom:2px;'>" + tableNum + "</div>" +
		"<div style='font-size:0.9em;color:#007bff;font-weight:bold;margin-bottom:4px;'>" + type.toUpperCase() + "</div>" +
		"<div style='flex:1; width:100%;'>" +
		items + note + 
		"</div>" +
		serverAndTime + 
		payBtn +
	"</div>";
}

// ─── Render all offline orders group ─────────────────────────────────────────

function renderOfflineOrdersGroup(offlineOrders) {
	if (!offlineOrders || offlineOrders.length === 0) return '';
	var html = "<div class='offline-orders-group' style='clear:both;width:100%;margin-top:30px;'>";
	html += "<h3 style='color:#dc3545;text-align:left;margin-bottom:10px;'>&#128683; Offline Orders (" + offlineOrders.length + ")</h3>";
	offlineOrders.forEach(function(orderData) {
		try {
			var order = (typeof orderData === 'string') ? JSON.parse(orderData) : orderData;
			html += renderOfflineOrderCard(order);
		} catch(e) {}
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

window.cashier_onOfflinePollTick = function() {
	if (navigator.onLine || $('#offlinePayModal').length > 0) return;
	var currentCount = cashier_getAllPendingOrders().length;
	if (lastOfflineOrderCount === -1 || currentCount !== lastOfflineOrderCount) {
		lastOfflineOrderCount = currentCount;
		displayOfflineOrdersOnly();
	}
};

// ─── Open offline order – payment modal (orderId-based) ──────────────────────

window.openOfflineOrder = function(orderId) {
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

window.closeOfflinePayModal = function() {
	$('#offlinePayModal').remove();
};

// ─── Pay an offline order (orderId-based) ────────────────────────────────────

window.payOfflineOrder = function(orderId, method) {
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

window.cashier_syncPaidOrders = function() {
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
			success: function() {
				var current = cashier_loadPaidList();
				var pos = current.indexOf(originalStr);
				if (pos > -1) current.splice(pos, 1);
				cashier_savePaidList(current);
				done++;
				setTimeout(function() { processNext(idx + 1); }, 400);
			},
			error: function() {
				failed++;
				setTimeout(function() { processNext(idx + 1); }, 400);
			}
		});
	}

	function resolveServerTimeIdThenMarkPaid(order, method, originalStr, idx) {
		$.ajax({
			url: baseUrl + 'loading',
			type: 'post',
			data: { type: 'get_cashier_offline_unpaid_orders' },
			success: function(res) {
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
				} catch (e2) {}
				if (tid) {
					console.log('[Cashier Offline] save_cart duplicate; paying existing time_id:', tid);
					markPaid(tid, method, originalStr, idx);
				} else {
					console.log('[Cashier Offline] Could not resolve server order for paid sync; will retry later');
					failed++;
					setTimeout(function() { processNext(idx + 1); }, 400);
				}
			},
			error: function() {
				failed++;
				setTimeout(function() { processNext(idx + 1); }, 400);
			}
		});
	}

	function processNext(i) {
		if (i >= toSync.length) {
			cashier_syncInProgress = false;
			if (done > 0) {
				console.log('[Cashier Offline] Synced ' + done + ' paid order(s). Failed: ' + failed);
				setTimeout(function() { cashier_navigate(); }, 1000);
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
				success: function(rid) {
					var t = (rid === null || rid === undefined) ? '' : String(rid).trim();
					if (t === 'redo' || t.indexOf('no_create') > -1) {
						failed++;
						setTimeout(function() { processNext(i + 1); }, 400);
						return;
					}
					if (!t || t === '0' || t.indexOf('invalid') > -1) {
						resolveServerTimeIdThenMarkPaid(order, method, toSync[i], i);
						return;
					}
					markPaid(t, method, toSync[i], i);
				},
				error: function() {
					failed++;
					setTimeout(function() { processNext(i + 1); }, 400);
				}
			});
		} catch(e) {
			failed++;
			processNext(i + 1);
		}
	}

	processNext(0);
};

// Queue full payment for an on-screen table (time id) when cashier is offline — sync via cashier_syncPaidOrders
window.cashier_queueOfflineTablePayment = function(timeId, methodType) {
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

window.addEventListener('offline', function() {
	$('#offline_indicator').show();
	displayOfflineOrdersOnly();
	if (typeof window.cashier_engine_startOfflinePolling === 'function') {
		window.cashier_engine_startOfflinePolling();
	}
});

window.addEventListener('online', function() {
	if (typeof window.cashier_engine_stopOfflinePolling === 'function') {
		window.cashier_engine_stopOfflinePolling();
	}
});

// A manual trigger to redraw the offline UI (called from Waiter iframe)
window.cashier_refreshOfflineUI = function() {
	$('#offline_indicator').show();
	displayOfflineOrdersOnly();
};

window.addEventListener('storage', function(e) {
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
} else {
	$('#offline_indicator').hide();
	displayAllOrdersWithOffline();
	// If we just reloaded or loaded the page and we are online, 
	// check if there are any offline-paid orders that need syncing.
	setTimeout(function() { 
		if (typeof cashier_syncPaidOrders === 'function') {
			cashier_syncPaidOrders(); 
		}
	}, 2000);
}