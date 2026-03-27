import java.io.*;
import java.net.*;
import java.util.*;
import java.util.concurrent.ConcurrentHashMap;
import java.util.regex.Pattern;
import java.util.regex.Matcher;

/**
 * Terminal Java Application
 * Nhận và xử lý các lệnh từ web application qua HTTP
 * Chạy trên port 9090
 */
public class Terminal {
    private static final int PORT = 9090;
    private static final String ENDPOINT = "/command";

    private static final Map<String, Object> systemInfo = new ConcurrentHashMap<>();
    private static final Map<String, Object> orders = new ConcurrentHashMap<>();

    // Trạng thái hệ thống
    private static boolean drawerOpen = false;
    private static boolean printerReady = true;
    private static int orderCounter = 1;

    public static void main(String[] args) {
        System.out.println("=== TERMINAL JAVA APPLICATION ===");
        System.out.println("Đang khởi động server trên port " + PORT + "...");

        // Khởi tạo thông tin hệ thống
        initializeSystemInfo();

        try (ServerSocket serverSocket = new ServerSocket(PORT)) {
            System.out.println("Server đã sẵn sàng nhận kết nối tại http://localhost:" + PORT);

            while (true) {
                Socket clientSocket = serverSocket.accept();
                System.out.println("Nhận kết nối từ: " + clientSocket.getInetAddress());

                // Xử lý request trong thread riêng
                new Thread(() -> handleRequest(clientSocket)).start();
            }
        } catch (IOException e) {
            System.err.println("Lỗi khởi động server: " + e.getMessage());
        }
    }

    // Simple JSON parsing utility class
    private static class SimpleJsonParser {
        public static Map<String, Object> parse(String json) {
            Map<String, Object> result = new HashMap<>();
            if (json == null || json.trim().isEmpty())
                return result;

            json = json.trim();
            if (!json.startsWith("{") || !json.endsWith("}"))
                return result;

            json = json.substring(1, json.length() - 1); // Remove { }

            Pattern pattern = Pattern.compile("\"([^\"]+)\"\\s*:\\s*([^,}]+)");
            Matcher matcher = pattern.matcher(json);

            while (matcher.find()) {
                String key = matcher.group(1);
                String value = matcher.group(2).trim();

                // Remove quotes if string value
                if (value.startsWith("\"") && value.endsWith("\"")) {
                    value = value.substring(1, value.length() - 1);
                    result.put(key, value);
                } else if ("true".equals(value) || "false".equals(value)) {
                    result.put(key, Boolean.parseBoolean(value));
                } else {
                    try {
                        if (value.contains(".")) {
                            result.put(key, Double.parseDouble(value));
                        } else {
                            result.put(key, Integer.parseInt(value));
                        }
                    } catch (NumberFormatException e) {
                        result.put(key, value);
                    }
                }
            }
            return result;
        }

        public static String stringify(Map<String, Object> map) {
            StringBuilder sb = new StringBuilder();
            sb.append("{");
            boolean first = true;
            for (Map.Entry<String, Object> entry : map.entrySet()) {
                if (!first)
                    sb.append(",");
                sb.append("\"").append(entry.getKey()).append("\":");
                Object value = entry.getValue();
                if (value instanceof String) {
                    sb.append("\"").append(escapeJson((String) value)).append("\"");
                } else if (value instanceof Boolean || value instanceof Number) {
                    sb.append(value);
                } else if (value instanceof Map) {
                    sb.append(stringify((Map<String, Object>) value));
                } else {
                    sb.append("\"").append(escapeJson(value.toString())).append("\"");
                }
                first = false;
            }
            sb.append("}");
            return sb.toString();
        }

        private static String escapeJson(String str) {
            if (str == null)
                return "";
            return str.replace("\\", "\\\\")
                    .replace("\"", "\\\"")
                    .replace("\n", "\\n")
                    .replace("\r", "\\r")
                    .replace("\t", "\\t");
        }

        public static String get(String json, String key) {
            Map<String, Object> parsed = parse(json);
            Object value = parsed.get(key);
            return value != null ? value.toString() : null;
        }

        public static boolean has(String json, String key) {
            return parse(json).containsKey(key);
        }
    }

    /**
     * Xử lý HTTP request
     */
    private static void handleRequest(Socket clientSocket) {
        try (BufferedReader in = new BufferedReader(new InputStreamReader(clientSocket.getInputStream()));
                PrintWriter out = new PrintWriter(clientSocket.getOutputStream(), true)) {

            // Đọc HTTP request
            StringBuilder request = new StringBuilder();
            String line;
            while ((line = in.readLine()) != null && !line.isEmpty()) {
                request.append(line).append("\n");
            }

            // Đọc body nếu có
            StringBuilder body = new StringBuilder();
            while (in.ready()) {
                body.append((char) in.read());
            }

            System.out.println("Request: " + request.toString());
            System.out.println("Body: " + body.toString());

            // Parse request
            String[] requestLines = request.toString().split("\n");
            String requestLine = requestLines[0];
            String[] parts = requestLine.split(" ");

            if (parts.length >= 2) {
                String method = parts[0];
                String path = parts[1];

                if ("OPTIONS".equals(method) && ENDPOINT.equals(path)) {
                    // Xử lý CORS preflight request
                    System.out.println("Xử lý OPTIONS request (CORS preflight)");
                    sendCorsResponse(out);
                } else if ("POST".equals(method) && ENDPOINT.equals(path)) {
                    // Xử lý command
                    String response = processCommand(body.toString());
                    sendHttpResponse(out, 200, "OK", response);
                } else {
                    sendHttpResponse(out, 404, "Not Found", "{\"error\": \"Endpoint not found\"}");
                }
            } else {
                sendHttpResponse(out, 400, "Bad Request", "{\"error\": \"Invalid request\"}");
            }

        } catch (IOException e) {
            System.err.println("Lỗi xử lý request: " + e.getMessage());
        } finally {
            try {
                clientSocket.close();
            } catch (IOException e) {
                System.err.println("Lỗi đóng socket: " + e.getMessage());
            }
        }
    }

    /**
     * Gửi CORS preflight response
     */
    private static void sendCorsResponse(PrintWriter out) {
        out.println("HTTP/1.1 200 OK");
        out.println("Access-Control-Allow-Origin: *");
        out.println("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        out.println("Access-Control-Allow-Headers: Content-Type, Authorization");
        out.println("Access-Control-Max-Age: 86400");
        out.println("Content-Length: 0");
        out.println();
        out.flush();
        System.out.println("Đã gửi CORS preflight response");
    }

    /**
     * Gửi HTTP response
     */
    private static void sendHttpResponse(PrintWriter out, int statusCode, String statusText, String body) {
        out.println("HTTP/1.1 " + statusCode + " " + statusText);
        out.println("Content-Type: application/json; charset=UTF-8");
        out.println("Access-Control-Allow-Origin: *");
        out.println("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        out.println("Access-Control-Allow-Headers: Content-Type, Authorization");
        out.println("Content-Length: " + body.getBytes().length);
        out.println();
        out.println(body);
        out.flush();
    }

    /**
     * Xử lý command từ web app
     */
    private static String processCommand(String requestBody) {
        try {
            String command = SimpleJsonParser.get(requestBody, "command");
            if (command == null) {
                command = "";
            }

            System.out.println("Nhận lệnh: " + command);

            Map<String, Object> response = new HashMap<>();
            response.put("success", true);
            response.put("timestamp", System.currentTimeMillis());

            switch (command.toLowerCase()) {
                case "ping":
                    response.put("data", Map.of("message", "pong", "status", "ok"));
                    break;

                case "create_order":
                    response.put("data", createOrder(requestBody));
                    break;

                case "open_drawer":
                    response.put("data", openDrawer());
                    break;

                case "getinfo":
                case "get_info":
                    response.put("data", getSystemInfo());
                    break;

                case "print":
                case "print_receipt":
                    response.put("data", printReceipt(requestBody));
                    break;

                case "process_payment":
                    response.put("data", processPayment(requestBody));
                    break;

                case "scan_barcode":
                    response.put("data", scanBarcode(requestBody));
                    break;

                case "update_config":
                    response.put("data", updateConfig(requestBody));
                    break;

                case "check_printer_status":
                    response.put("data", checkPrinterStatus());
                    break;

                case "check_drawer_status":
                    response.put("data", checkDrawerStatus());
                    break;

                case "get_system_info":
                    response.put("data", getSystemInfo());
                    break;

                default:
                    response.put("success", false);
                    response.put("error", "Lệnh không được hỗ trợ: " + command);
                    break;
            }

            return SimpleJsonParser.stringify(response);

        } catch (Exception e) {
            System.err.println("Lỗi xử lý command: " + e.getMessage());
            Map<String, Object> errorResponse = new HashMap<>();
            errorResponse.put("success", false);
            errorResponse.put("error", "Lỗi xử lý: " + e.getMessage());
            errorResponse.put("timestamp", System.currentTimeMillis());

            try {
                return SimpleJsonParser.stringify(errorResponse);
            } catch (Exception ex) {
                return "{\"success\": false, \"error\": \"Lỗi JSON\"}";
            }
        }
    }

    /**
     * Tạo đơn hàng mới
     */
    private static Map<String, Object> createOrder(String requestData) {
        String orderId = "ORD-" + String.format("%06d", orderCounter++);

        Map<String, Object> order = new HashMap<>();
        order.put("id", orderId);
        order.put("status", "created");
        order.put("created_at", new Date().toString());

        // Lấy dữ liệu từ request
        if (SimpleJsonParser.has(requestData, "items")) {
            order.put("items", SimpleJsonParser.get(requestData, "items"));
        }
        if (SimpleJsonParser.has(requestData, "customer")) {
            order.put("customer", SimpleJsonParser.get(requestData, "customer"));
        }
        if (SimpleJsonParser.has(requestData, "total")) {
            String totalStr = SimpleJsonParser.get(requestData, "total");
            try {
                order.put("total", Double.parseDouble(totalStr));
            } catch (NumberFormatException e) {
                order.put("total", totalStr);
            }
        }

        orders.put(orderId, order);

        System.out.println("Đã tạo đơn hàng: " + orderId);

        Map<String, Object> result = new HashMap<>();
        result.put("order", order);
        result.put("message", "Đơn hàng đã được tạo thành công");

        return result;
    }

    /**
     * Mở ngăn kéo tiền
     */
    private static Map<String, Object> openDrawer() {
        drawerOpen = true;

        // Giả lập thời gian mở ngăn kéo
        try {
            Thread.sleep(1000);
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }

        System.out.println("Ngăn kéo tiền đã mở");

        Map<String, Object> result = new HashMap<>();
        result.put("drawer_status", "open");
        result.put("message", "Ngăn kéo tiền đã mở");

        return result;
    }

    /**
     * Lấy thông tin hệ thống
     */
    private static Map<String, Object> getSystemInfo() {
        systemInfo.put("last_updated", new Date().toString());
        systemInfo.put("drawer_open", drawerOpen);
        systemInfo.put("printer_ready", printerReady);
        systemInfo.put("total_orders", orders.size());

        return new HashMap<>(systemInfo);
    }

    /**
     * In hóa đơn
     */
    private static Map<String, Object> printReceipt(String requestData) {
        if (!printerReady) {
            Map<String, Object> result = new HashMap<>();
            result.put("success", false);
            result.put("message", "Máy in không sẵn sàng");
            return result;
        }

        String content = SimpleJsonParser.has(requestData, "content") ? SimpleJsonParser.get(requestData, "content")
                : "Hóa đơn mặc định";

        // Giả lập thời gian in
        try {
            Thread.sleep(2000);
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }

        System.out.println("Đang in: " + content);

        Map<String, Object> result = new HashMap<>();
        result.put("printed", true);
        result.put("content", content);
        result.put("message", "In hóa đơn thành công");

        return result;
    }

    /**
     * Xử lý thanh toán
     */
    private static Map<String, Object> processPayment(String requestData) {
        double amount = 0.0;
        if (SimpleJsonParser.has(requestData, "amount")) {
            try {
                amount = Double.parseDouble(SimpleJsonParser.get(requestData, "amount"));
            } catch (NumberFormatException e) {
                amount = 0.0;
            }
        }

        String method = SimpleJsonParser.has(requestData, "method") ? SimpleJsonParser.get(requestData, "method")
                : "cash";

        System.out.println("Xử lý thanh toán: " + amount + " VND bằng " + method);

        Map<String, Object> result = new HashMap<>();
        result.put("amount", amount);
        result.put("method", method);
        result.put("transaction_id", "TXN-" + System.currentTimeMillis());
        result.put("status", "completed");
        result.put("message", "Thanh toán thành công");

        return result;
    }

    /**
     * Quét mã vạch
     */
    private static Map<String, Object> scanBarcode(String requestData) {
        int timeout = 5000;
        if (SimpleJsonParser.has(requestData, "timeout")) {
            try {
                timeout = Integer.parseInt(SimpleJsonParser.get(requestData, "timeout"));
            } catch (NumberFormatException e) {
                timeout = 5000;
            }
        }

        System.out.println("Đang quét mã vạch (timeout: " + timeout + "ms)...");

        // Giả lập thời gian quét
        try {
            Thread.sleep(Math.min(timeout, 3000));
        } catch (InterruptedException e) {
            Thread.currentThread().interrupt();
        }

        // Giả lập mã vạch
        String barcode = "1234567890123";

        Map<String, Object> result = new HashMap<>();
        result.put("barcode", barcode);
        result.put("scanned", true);
        result.put("message", "Quét mã vạch thành công");

        return result;
    }

    /**
     * Cập nhật cấu hình
     */
    private static Map<String, Object> updateConfig(String requestData) {
        Map<String, Object> config = new HashMap<>();

        if (SimpleJsonParser.has(requestData, "printer_ip")) {
            config.put("printer_ip", SimpleJsonParser.get(requestData, "printer_ip"));
        }
        if (SimpleJsonParser.has(requestData, "receipt_width")) {
            try {
                config.put("receipt_width", Integer.parseInt(SimpleJsonParser.get(requestData, "receipt_width")));
            } catch (NumberFormatException e) {
                config.put("receipt_width", SimpleJsonParser.get(requestData, "receipt_width"));
            }
        }
        if (SimpleJsonParser.has(requestData, "auto_cut")) {
            String autoCutStr = SimpleJsonParser.get(requestData, "auto_cut");
            config.put("auto_cut", "true".equals(autoCutStr));
        }

        System.out.println("Cập nhật cấu hình: " + config);

        Map<String, Object> result = new HashMap<>();
        result.put("config", config);
        result.put("message", "Cấu hình đã được cập nhật");

        return result;
    }

    /**
     * Kiểm tra trạng thái máy in
     */
    private static Map<String, Object> checkPrinterStatus() {
        Map<String, Object> result = new HashMap<>();
        result.put("ready", printerReady);
        result.put("status", printerReady ? "online" : "offline");
        result.put("message", printerReady ? "Máy in sẵn sàng" : "Máy in không sẵn sàng");

        return result;
    }

    /**
     * Kiểm tra trạng thái ngăn kéo
     */
    private static Map<String, Object> checkDrawerStatus() {
        Map<String, Object> result = new HashMap<>();
        result.put("open", drawerOpen);
        result.put("status", drawerOpen ? "open" : "closed");
        result.put("message", drawerOpen ? "Ngăn kéo đang mở" : "Ngăn kéo đang đóng");

        return result;
    }

    /**
     * Khởi tạo thông tin hệ thống
     */
    private static void initializeSystemInfo() {
        systemInfo.put("app_name", "Terminal Java Application");
        systemInfo.put("version", "1.0.0");
        systemInfo.put("java_version", System.getProperty("java.version"));
        systemInfo.put("os_name", System.getProperty("os.name"));
        systemInfo.put("os_version", System.getProperty("os.version"));
        systemInfo.put("started_at", new Date().toString());
        systemInfo.put("port", PORT);
    }
}