# AWPL Lab 02 — internal ops backend (never published; reachable only via SSRF).
FROM php:8.2-cli
COPY internal-admin/index.php /app/index.php
EXPOSE 8080
# Single router file handles "/" and "/vault".
CMD ["php", "-S", "0.0.0.0:8080", "/app/index.php"]
