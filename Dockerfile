# Render has no native PHP runtime, so the app runs from this Docker image.
# Based on Render's official Laravel example (render-examples/php-laravel-docker):
# Nginx + PHP-FPM, deploy script runs on container start.
FROM richarvey/nginx-php-fpm:3.1.6

COPY . .

# Image behaviour (see https://github.com/richarvey/nginx-php-fpm)
ENV SKIP_COMPOSER=1
ENV WEBROOT=/var/www/html/public
ENV PHP_ERRORS_STDERR=1
ENV RUN_SCRIPTS=1
ENV REAL_IP_HEADER=1

# Laravel / demo defaults (overridden by Render env vars in render.yaml)
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr

CMD ["/start.sh"]
