FROM php:7.4-fpm-alpine

# ติดตั้งส่วนขยาย MySQL (mysqli) และเครื่องมือพื้นฐานที่จำเป็น (เช่น ping/shell_exec)
RUN apk add --no-cache mariadb-client
RUN docker-php-ext-install mysqli pdo pdo_mysql

# คัดลอกโค้ด Web App เข้าไป
COPY index.php /var/www/html/index.php
COPY init.sql /docker-entrypoint-initdb.d/init.sql

# คำสั่งเริ่มต้น: ให้รันเฉพาะ PHP-FPM เท่านั้น (พอร์ต 9000)
CMD ["php-fpm"] 

EXPOSE 9000