// Minimal cashier.js: Only handles offline orders rendering

// Helper: Render a single offline order as a .tableImage card
function renderOfflineOrderCard(order, index) {
	let tableNum = (order.package_input || '').split('--')[1] || 'OFF';
	let type = (order.package_input || '').split('--')[0] || 'offline';
	let items = '';
	if (order.cart_key && order.cart_value) {
		for (let i = 0; i < order.cart_key.length; i++) {
			items += `<div style='font-size:1em;'>${order.cart_value[i]} x ${order.cart_key[i]}</div>`;
		}
	}
	let note = order.note_delimiter ? `<div style='font-size:0.9em;color:#b00;'>${order.note_delimiter}</div>` : '';
	let server = order.user_nickname ? `<div style='font-size:0.9em;color:#555;'>By: ${order.user_nickname}</div>` : '';
	let badge = `<div style='position:absolute;top:5px;right:5px;background:#dc3545;color:white;padding:2px 8px;border-radius:6px;font-size:0.9em;font-weight:bold;z-index:2;'>OFFLINE</div>`;
	let time = order.timestamp ? `<div style='font-size:0.8em;color:#888;'>${new Date(order.timestamp).toLocaleTimeString()}</div>` : '';
	return `
	<div class="tableImage" style="position:relative;min-width:180px;min-height:230px;background:#fffbe6;border:2px solid #dc3545;">
		${badge}
		<div style="font-size:4.2em;font-weight:bold;color:#333;">${tableNum}</div>
		<div style="font-size:1.1em;color:#007bff;margin-bottom:4px;">${type.toUpperCase()}</div>
		${items}
		${note}
		${server}
		${time}
	</div>
	`;
}

// Helper: Render all offline orders as a group
function renderOfflineOrdersGroup(offlineOrders) {
	if (!offlineOrders || offlineOrders.length === 0) return '';
	let html = '<div class="offline-orders-group" style="clear:both;width:100%;margin-top:30px;">';
	html += '<h3 style="color:#dc3545;text-align:left;margin-bottom:10px;">Offline Orders</h3>';
	offlineOrders.forEach((orderData, idx) => {
		try {
			const order = typeof orderData === 'string' ? JSON.parse(orderData) : orderData;
			html += renderOfflineOrderCard(order, idx);
		} catch (e) {}
	});
	html += '</div>';
	return html;
}

// When online, append offline orders group (if any) below existing content
function displayAllOrdersWithOffline() {
	let offlineOrders = [];
	try {
		const storedOrders = localStorage.getItem('ORDER_OFFLINE_LIST');
		if (storedOrders) offlineOrders = JSON.parse(storedOrders);
	} catch (e) {}
	$("#loading_page .offline-orders-group").remove();
	let html = renderOfflineOrdersGroup(offlineOrders);
	if (html) {
		$("#loading_page").append(html);
	}
}

// When offline, show only offline orders
function displayOfflineOrdersOnly() {
	let offlineOrders = [];
	try {
		const storedOrders = localStorage.getItem('ORDER_OFFLINE_LIST');
		if (storedOrders) offlineOrders = JSON.parse(storedOrders);
	} catch (e) {}
	$("#loading_page").html('');
	let offlineMessage = '<div class="offline-mode-message" style="margin: 20px 0; padding: 15px; background: #f8d7da; border: 2px solid #dc3545; border-radius: 8px; text-align: center;">';
	offlineMessage += '<h3 style="color: #721c24; margin-bottom: 10px;"><span style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8em; margin-right: 10px;">OFFLINE MODE</span>Cashier Page</h3>';
	offlineMessage += '<p style="color: #721c24; font-size: 1.1em;">No internet connection. Showing offline orders only.</p>';
	offlineMessage += '</div>';
	$("#loading_page").prepend(offlineMessage);
	let html = renderOfflineOrdersGroup(offlineOrders);
	if (html) {
		$("#loading_page").append(html);
	} else {
		let noOrdersMessage = '<div class="no-offline-orders" style="margin: 20px 0; padding: 15px; background: #d1ecf1; border: 2px solid #bee5eb; border-radius: 8px; text-align: center;">';
		noOrdersMessage += '<h4 style="color: #0c5460;">No Offline Orders</h4>';
		noOrdersMessage += '<p style="color: #0c5460;">No offline orders are currently stored.</p>';
		noOrdersMessage += '</div>';
		$("#loading_page").append(noOrdersMessage);
	}
}

// Auto-switch display based on online/offline status
window.addEventListener('offline', function() {
	displayOfflineOrdersOnly();
});
window.addEventListener('online', function() {
	displayAllOrdersWithOffline();
});

// On initial page load, show appropriate orders
if (!navigator.onLine) {
	displayOfflineOrdersOnly();
} else {
	displayAllOrdersWithOffline();
}