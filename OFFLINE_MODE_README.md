# Offline Mode for Restaurant POS System

## Overview
The restaurant POS system now supports offline mode, allowing orders to be saved locally when internet connection is lost and automatically synced when connection is restored.

## Features

### 1. Automatic Network Detection
- Detects when internet connection is lost/gained
- Shows visual indicator in top-right corner
- Green = Online, Red = Offline

### 2. Local Storage
- Orders are saved to browser's localStorage
- Survives page refreshes and browser restarts
- Each order gets unique ID and timestamp

### 3. Automatic Sync
- When internet returns, automatically syncs all offline orders
- Processes orders one by one with delays to avoid server overload
- Shows sync progress and results

### 4. Manual Controls
- Manual sync button in status indicator
- Check offline orders status
- Test functions for development

## How It Works

### When Internet is Lost:
1. System detects network disconnection
2. Shows "Offline Mode" message
3. Orders are saved locally with timestamp
4. Status indicator turns red

### When Internet Returns:
1. System detects network reconnection
2. Shows "Syncing" message
3. Automatically processes all offline orders
4. Removes successfully synced orders from local storage
5. Status indicator turns green

### Order Processing:
- Orders older than 24 hours are automatically skipped
- Failed orders remain in local storage for retry
- Duplicate prevention still works
- All original order data is preserved

## User Interface

### Status Indicator
Located in top-right corner:
- **Green background**: Online mode
- **Red background**: Offline mode
- **Number badge**: Count of pending offline orders
- **Sync button**: Manual sync option

### Cashier Page Offline Orders
- **Yellow section** at top of cashier page
- **"OFFLINE" label** clearly marked
- **Order details** including items, quantities, notes
- **Timestamp** showing when order was created
- **Sync buttons** for individual orders
- **Delete buttons** to remove unwanted orders
- **"Sync All" button** in top menu

### Modal Messages
- Network status changes
- Offline order saves
- Sync progress and results
- Error notifications

## Functions Available

### For Users:
- `manualSync()` - Manually sync offline orders
- `checkOfflineOrders()` - Check status of offline orders

### For Developers:
- `testOfflineMode()` - Simulate offline mode
- `testOnlineMode()` - Simulate online mode

## Technical Details

### Storage
- Uses browser localStorage
- Key: 'ORDER_OFFLINE_LIST'
- Data: JSON array of order objects

### Order Object Structure:
```javascript
{
  cart_key: "...",
  cart_value: "...",
  addon: "...",
  note_delimiter: "...",
  package_input: "...",
  print_to_kit: "...",
  user_nickname: "...",
  hold_position_list: "...",
  timestamp: "2024-01-01T12:00:00.000Z",
  orderId: "offline_1704110400000_abc123"
}
```

### Sync Process:
1. Check if sync already in progress
2. Create copy of offline orders array
3. Process each order individually
4. Remove successful orders from local storage
5. Update status indicator
6. Show results to user

## Testing

### Quick Test (Recommended):
1. Open browser console (F12)
2. Run: `testOfflineOrderFlow()` - complete test in one command
3. Or run step by step:
   - `testAddItem()` - adds a test item to cart
   - `testOfflineMode()` - activates offline mode
   - Try to submit the order - should save locally
   - `testOnlineMode()` - activates online mode
   - Check if order syncs automatically

### Manual Testing:
1. Open browser console
2. Run: `testOfflineMode()`
3. Add items to cart normally
4. Try to submit an order
5. Order should be saved locally
6. Run: `testOnlineMode()`
7. Offline orders should sync automatically

### Real Network Testing:
1. Disconnect internet
2. Submit orders (they'll be saved locally)
3. Reconnect internet
4. Orders should sync automatically

### Troubleshooting Test:
- Run: `checkOfflineOrders()` - check pending orders
- Run: `manualSync()` - force manual sync
- Run: `addTestOfflineOrder()` - add test order to cashier page
- Run: `refreshOfflineOrdersManual()` - manually refresh cashier display
- Run: `debugOfflineOrders()` - debug current state
- Run: `forceDisplayOfflineOrders()` - force display offline orders
- Run: `testOfflineMode()` - test offline mode detection in cashier
- Check browser console for error messages

## Browser Compatibility
- Requires modern browser with localStorage support
- Works with Chrome, Firefox, Safari, Edge
- Requires JavaScript enabled

## Security Notes
- Orders are stored locally in browser
- No encryption of local data
- Clear localStorage to remove all offline orders
- Orders expire after 24 hours automatically

## Troubleshooting

### Orders Not Syncing:
1. Check internet connection
2. Run `manualSync()` manually
3. Check browser console for errors
4. Verify server is responding

### Status Indicator Not Showing:
1. Refresh page
2. Check JavaScript is enabled
3. Check for console errors

### Lost Offline Orders:
1. Check localStorage in browser dev tools
2. Verify browser supports localStorage
3. Check if localStorage was cleared

## Future Enhancements
- Add encryption for local storage
- Implement retry with exponential backoff
- Add order priority system
- Support for partial order sync
- Better error handling and recovery 