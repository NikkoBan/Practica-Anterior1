FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

ENV PORT=10000
EXPOSE 10000

COPY src/ /var/www/html/
COPY start-apache.sh /usr/local/bin/start-apache.sh
RUN chmod +x /usr/local/bin/start-apache.sh

ENTRYPOINT ["/usr/local/bin/start-apache.sh"]
