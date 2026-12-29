# AWPL Lab 01 — vulnerable web target (NimbusNet NOC Console)
# Apache + PHP, plus the CLI tools the lecture's payloads rely on.
FROM php:8.2-apache

# iputils-ping  -> makes `ping` actually work (the app's legit feature)
# netcat-traditional -> `nc` WITH the -e flag (lecture's reverse shell)
# dnsutils (dig), curl -> out-of-band exfil payloads
# procps (ps), net-tools (netstat), iproute2 -> blue-team detection exercises
RUN apt-get update && apt-get install -y --no-install-recommends \
        iputils-ping \
        netcat-traditional \
        dnsutils \
        curl \
        procps \
        net-tools \
        iproute2 \
    && rm -rf /var/lib/apt/lists/*

# Make the classic `nc ... -e /bin/bash` available as plain `nc`.
RUN update-alternatives --set nc /bin/nc.traditional || true

# Vulnerable application
COPY app/ /var/www/html/

# The web root is writable by the service account (as on many real apps that
# keep caches/uploads there). This is what lets the socket-reverse-shell mission
# drop a .php payload via RCE and trigger it over HTTP — the lecture's webshell.php.
RUN chown -R www-data:www-data /var/www/html

# Plant flags. flag1/3/5 live OUTSIDE the web root (reachable only via RCE,
# never over HTTP); flag4 lives in /opt and is framed as the reverse-shell goal.
RUN mkdir -p /var/www/flags /opt/noc
COPY flags/flag1_rce.txt     /var/www/flags/flag1_rce.txt
COPY flags/flag3_post.txt    /var/www/flags/flag3_post.txt
COPY flags/flag5_blind.txt   /var/www/flags/flag5_blind.txt
COPY flags/flag4_revshell.txt /opt/noc/flag4_revshell.txt
COPY flags/flag6_socket.txt   /opt/noc/flag6_socket.txt
RUN chown -R www-data:www-data /var/www/flags /opt/noc \
    && chmod 640 /var/www/flags/*.txt /opt/noc/*.txt

EXPOSE 80
