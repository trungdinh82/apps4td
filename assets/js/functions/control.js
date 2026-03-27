/**
 * Gửi lệnh xuống Java app local qua HTTP (giả sử Java app lắng nghe tại http://localhost:8080/command)
 * @param {string} command - Lệnh cần gửi
 * @param {object} [data] - Dữ liệu bổ sung (nếu có)
 * @returns {Promise<any>} - Kết quả trả về từ Java app
 */
function sendCommandToJavaApp(command, data = {}) {
    // Gọi trực tiếp Java app (đã có CORS headers)
    const javaUrl = "http://localhost:9090/command";

    return fetch(javaUrl, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({ command, ...data }),
    }).then((response) => {
        if (!response.ok) throw new Error("Java app không phản hồi hợp lệ");
        return response.json();
    }).catch((error) => {
        console.error("Lỗi kết nối đến Java app:", error);

        // Kiểm tra loại lỗi
        if (error.message.includes("ERR_BLOCKED_BY_CLIENT")) {
            throw new Error("Request bị chặn bởi ad blocker hoặc extension. Vui lòng tắt ad blocker và thử lại.");
        } else if (error.message.includes("Failed to fetch")) {
            throw new Error("Không thể kết nối đến Java app. Kiểm tra xem Java app có đang chạy trên port 9090 không.");
        } else {
            throw new Error("Lỗi không xác định: " + error.message);
        }
    });
}

// Hàm thay thế sử dụng XMLHttpRequest (ít bị chặn hơn)
function sendCommandToJavaAppXHR(command, data = {}) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        const javaUrl = "http://localhost:9090/command";
        xhr.open("POST", javaUrl, true);
        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        resolve(response);
                    } catch (e) {
                        reject(new Error("Không thể parse response JSON"));
                    }
                } else {
                    reject(new Error(`HTTP Error: ${xhr.status} - ${xhr.statusText}`));
                }
            }
        };

        xhr.onerror = function () {
            reject(new Error("Lỗi kết nối mạng"));
        };

        xhr.send(JSON.stringify({ command, ...data }));
    });
}

// Hàm thử kết nối với nhiều phương pháp
async function sendCommandToJavaAppSafe(command, data = {}) {
    try {
        // Thử fetch trước
        return await sendCommandToJavaApp(command, data);
    } catch (error) {
        console.warn("Fetch failed, trying XMLHttpRequest:", error.message);
        try {
            // Thử XMLHttpRequest
            return await sendCommandToJavaAppXHR(command, data);
        } catch (xhrError) {
            console.error("Cả hai phương pháp đều thất bại:", xhrError.message);
            throw new Error(`Không thể kết nối đến Java app. Lỗi: ${xhrError.message}`);
        }
    }
}

// ===== VÍ DỤ SỬ DỤNG sendCommandToJavaApp =====

// Ví dụ 1: Gửi lệnh đơn giản
function example1_SimpleCommand() {
    sendCommandToJavaApp("ping")
        .then((result) => console.log("Kết quả ping:", result))
        .catch((error) => console.error("Lỗi:", error));
}

// Ví dụ 2: Gửi lệnh với dữ liệu
function example2_CommandWithData() {
    const data = {
        message: "Hello from JavaScript",
        timestamp: new Date().toISOString(),
    };

    sendCommandToJavaApp("echo", data)
        .then((result) => console.log("Echo result:", result))
        .catch((error) => console.error("Lỗi:", error));
}

// Ví dụ 3: Gửi lệnh file operations
function example3_FileOperations() {
    const fileData = {
        filename: "test.txt",
        content: "Nội dung file test",
        action: "create",
    };

    sendCommandToJavaApp("file", fileData)
        .then((result) => console.log("File operation result:", result))
        .catch((error) => console.error("Lỗi:", error));
}

// Ví dụ 4: Gửi lệnh database
function example4_DatabaseCommand() {
    const dbData = {
        query: "SELECT * FROM users",
        database: "mydb",
    };

    sendCommandToJavaApp("database", dbData)
        .then((result) => console.log("Database result:", result))
        .catch((error) => console.error("Lỗi:", error));
}

// Ví dụ 5: Gửi lệnh system info
function example5_SystemInfo() {
    sendCommandToJavaApp("systeminfo")
        .then((result) => {
            console.log("System Info:", result);
            // Hiển thị thông tin lên UI
            document.getElementById("systemInfo").innerHTML = JSON.stringify(
                result,
                null,
                2
            );
        })
        .catch((error) => console.error("Lỗi:", error));
}

// Ví dụ 6: Gửi lệnh với async/await
async function example6_AsyncAwait() {
    try {
        const result = await sendCommandToJavaApp("status", {
            check: "all",
            verbose: true,
        });
        console.log("Status check result:", result);
        return result;
    } catch (error) {
        console.error("Lỗi khi kiểm tra status:", error);
        throw error;
    }
}

// Ví dụ 7: Gửi lệnh với callback
function example7_WithCallback(callback) {
    sendCommandToJavaApp("process", {
        action: "list",
        format: "json",
    })
        .then((result) => {
            if (callback) callback(null, result);
        })
        .catch((error) => {
            if (callback) callback(error, null);
        });
}

// Ví dụ 8: Gửi lệnh batch (nhiều lệnh)
async function example8_BatchCommands() {
    const commands = [
        { command: "ping", data: { host: "google.com" } },
        { command: "time", data: {} },
        { command: "memory", data: { unit: "MB" } },
    ];

    const results = [];

    for (const cmd of commands) {
        try {
            const result = await sendCommandToJavaApp(cmd.command, cmd.data);
            results.push({ command: cmd.command, result, success: true });
        } catch (error) {
            results.push({
                command: cmd.command,
                error: error.message,
                success: false,
            });
        }
    }

    console.log("Batch results:", results);
    return results;
}

// Ví dụ 9: Gửi lệnh với retry logic
async function example9_WithRetry(command, data = {}, maxRetries = 3) {
    for (let attempt = 1; attempt <= maxRetries; attempt++) {
        try {
            const result = await sendCommandToJavaApp(command, data);
            console.log(`Lệnh ${command} thành công ở lần thử ${attempt}`);
            return result;
        } catch (error) {
            console.warn(`Lần thử ${attempt} thất bại:`, error.message);

            if (attempt === maxRetries) {
                throw new Error(`Lệnh ${command} thất bại sau ${maxRetries} lần thử`);
            }

            // Đợi 1 giây trước khi thử lại
            await new Promise((resolve) => setTimeout(resolve, 1000));
        }
    }
}

// Ví dụ 10: Gửi lệnh với timeout
function example10_WithTimeout(command, data = {}, timeoutMs = 5000) {
    const timeoutPromise = new Promise((_, reject) => {
        setTimeout(() => reject(new Error("Timeout")), timeoutMs);
    });

    const commandPromise = sendCommandToJavaApp(command, data);

    return Promise.race([commandPromise, timeoutPromise])
        .then((result) => {
            console.log(`Lệnh ${command} hoàn thành trong thời gian cho phép`);
            return result;
        })
        .catch((error) => {
            console.error(`Lệnh ${command} timeout hoặc lỗi:`, error.message);
            throw error;
        });
}

// ===== HÀM TESTING CŨ =====
window.terminalTesting = function () {
    command = prompt("Enter Terminal Command");
    content = prompt("Enter Content (if any)");

    // Sử dụng hàm an toàn hơn
    sendCommandToJavaAppSafe(command, { content })
        .then(result => {
            console.log("Kết quả:", result);
            alert("Thành công! Kiểm tra console để xem kết quả.");
        })
        .catch(error => {
            console.error("Lỗi:", error);
            alert("Lỗi: " + error.message);
        });
};

// ===== HÀM TEST KẾT NỐI =====
window.testConnection = function () {
    console.log("=== Test kết nối đến Java app ===");

    sendCommandToJavaAppSafe("getinfo", { test: true })
        .then(result => {
            console.log("✅ Kết nối thành công:", result);
            alert("✅ Kết nối thành công đến Java app!\n\nThông tin hệ thống:\n" + JSON.stringify(result.data, null, 2));
        })
        .catch(error => {
            console.error("❌ Kết nối thất bại:", error);
            alert("❌ Kết nối thất bại: " + error.message + "\n\nHướng dẫn:\n1. Kiểm tra Java app có đang chạy trên port 9090\n2. Tắt ad blocker nếu có\n3. Thử refresh trang");
        });
};

// ===== HÀM TEST CÁC LỆNH JAVA APP =====
window.testJavaCommands = function () {
    console.log("=== Test các lệnh Java app ===");

    // Test 1: Lấy thông tin hệ thống
    sendCommandToJavaApp("getinfo")
        .then(result => {
            console.log("✅ getinfo:", result);
            return sendCommandToJavaApp("check_printer_status");
        })
        .then(result => {
            console.log("✅ check_printer_status:", result);
            return sendCommandToJavaApp("check_drawer_status");
        })
        .then(result => {
            console.log("✅ check_drawer_status:", result);
            return sendCommandToJavaApp("create_order", {
                items: "Cà phê đen, Bánh mì",
                customer: "Khách hàng test",
                total: 50000
            });
        })
        .then(result => {
            console.log("✅ create_order:", result);
            alert("✅ Tất cả lệnh Java app hoạt động bình thường!");
        })
        .catch(error => {
            console.error("❌ Lỗi test lệnh:", error);
            alert("❌ Lỗi test lệnh: " + error.message);
        });
};

// ===== HÀM TEST TẠO ĐƠN HÀNG =====
window.testCreateOrder = function () {
    const orderData = {
        items: "Cà phê đen x2, Bánh mì thịt x1",
        customer: "Nguyễn Văn A",
        total: 75000
    };

    sendCommandToJavaApp("create_order", orderData)
        .then(result => {
            console.log("✅ Tạo đơn hàng thành công:", result);
            alert("✅ Tạo đơn hàng thành công!\n\nID: " + result.data.order.id + "\nTổng tiền: " + result.data.order.total + " VND");
        })
        .catch(error => {
            console.error("❌ Lỗi tạo đơn hàng:", error);
            alert("❌ Lỗi tạo đơn hàng: " + error.message);
        });
};

// ===== HÀM TEST MỞ NGĂN KÉO =====
window.testOpenDrawer = function () {
    sendCommandToJavaApp("open_drawer")
        .then(result => {
            console.log("✅ Mở ngăn kéo thành công:", result);
            alert("✅ " + result.data.message);
        })
        .catch(error => {
            console.error("❌ Lỗi mở ngăn kéo:", error);
            alert("❌ Lỗi mở ngăn kéo: " + error.message);
        });
};

// ===== HÀM TEST IN HÓA ĐƠN =====
window.testPrintReceipt = function () {
    const receiptData = {
        content: "HÓA ĐƠN BÁN HÀNG\n\nCà phê đen x2: 40,000 VND\nBánh mì thịt x1: 35,000 VND\n\nTỔNG CỘNG: 75,000 VND\n\nCảm ơn quý khách!"
    };

    sendCommandToJavaApp("print_receipt", receiptData)
        .then(result => {
            console.log("✅ In hóa đơn thành công:", result);
            alert("✅ " + result.data.message);
        })
        .catch(error => {
            console.error("❌ Lỗi in hóa đơn:", error);
            alert("❌ Lỗi in hóa đơn: " + error.message);
        });
};

// ===== HÀM TESTING MỚI VỚI CÁC VÍ DỤ =====
window.testExamples = function () {
    console.log("=== Bắt đầu test các ví dụ ===");

    // Test ví dụ đơn giản
    example1_SimpleCommand();

    // Test ví dụ với dữ liệu
    setTimeout(() => example2_CommandWithData(), 1000);

    // Test ví dụ async/await
    setTimeout(() => example6_AsyncAwait(), 2000);

    // Test ví dụ batch
    setTimeout(() => example8_BatchCommands(), 3000);
};
