# AWPL Lab 02 — Vaultline Integrations Console (the SSRF-vulnerable front-end).
FROM php:8.2-apache

# ext-curl and allow_url_fopen (file://, http://) ship enabled in the official
# image; add CA certs for completeness.
RUN apt-get update && apt-get install -y --no-install-recommends ca-certificates \
    && rm -rf /var/lib/apt/lists/*

COPY app/ /var/www/html/

# file:// target for the non-HTTP-scheme mission (flag 6), outside the web root.
RUN mkdir -p /opt/vaultline
COPY flags/secret.key /opt/vaultline/secret.key
RUN chown -R www-data:www-data /opt/vaultline && chmod 640 /opt/vaultline/secret.key

EXPOSE 80
