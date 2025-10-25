# waf-nginx-crs/Dockerfile
FROM owasp/modsecurity-crs:4.19.0-nginx-alpine-202510030310

# ตั้งค่า Environment Variables สำหรับ ModSecurity (CRS PL2)
ENV BLOCKING_PARANOIA=2 \
    ANOMALY_INBOUND=10 \
    MODSEC_AUDIT_LOG=/tmp/modsec_audit.log \
    ERRORLOG=/tmp/modsec_error.log \
    MODSEC_RULE_ENGINE=on


# คัดลอก Nginx config ที่เป็น template เข้าไป
COPY nginx.conf /etc/nginx/templates/conf.d/default.conf.template

COPY modsecurity.conf /etc/modsecurity/modsecurity.conf

EXPOSE 8080