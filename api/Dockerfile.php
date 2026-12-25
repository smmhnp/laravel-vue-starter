FROM php:8.5.12-fpm

# --------------------- set mirror ---------------------
# RUN rm -f /etc/apt/sources.list.d/* && \
#     echo 'deb http://debian.mobinhost.com/debian trixie main' > /etc/apt/sources.list

# --------------------- install tools ---------------------
RUN apt-get update --allow-insecure-repositories || true && \
    apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    nano \
    net-tools \
    iputils-ping \
    traceroute\
    --ignore-missing \
    --allow-unauthenticated \
    --no-install-recommends \
    && apt-get clean

#build command
#	docker build -f Dockerfile.php -t php-toolbox:8.5 .