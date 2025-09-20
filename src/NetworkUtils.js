// src/NetworkUtils.js - Network-related utility functions
import net from 'net';
import http from 'http';

export class NetworkUtils {
    static async findAvailablePort(startPort = 8000) {
        return new Promise((resolve) => {
            const server = net.createServer();

            server.listen(startPort, () => {
                const port = server.address().port;
                server.close(() => resolve(port));
            });

            server.on('error', () => {
                NetworkUtils.findAvailablePort(startPort + 1).then(resolve);
            });
        });
    }

    static async waitForServer(url, timeout = 30000) {
        const start = Date.now();

        return new Promise((resolve, reject) => {
            const check = () => {
                const req = http.get(url, (res) => {
                    // Accept any status < 500 as "up"
                    if (res.statusCode < 500) {
                        resolve(url);
                    } else {
                        retry();
                    }
                });

                req.on('error', () => retry());

                req.setTimeout(3000, () => {
                    req.destroy();
                    retry();
                });
            };

            function retry() {
                if (Date.now() - start > timeout) {
                    return reject(new Error(`Server did not start within ${timeout}ms`));
                }
                setTimeout(check, 400);
            }

            check();
        });
    }
}