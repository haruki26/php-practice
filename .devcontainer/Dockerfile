FROM php:8.2-apache

ARG USER_NAME=vscode
ARG USER_ID=1000
ARG GROUP_ID=${USER_ID}

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
    git \
    sudo \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql

RUN groupadd -g ${GROUP_ID} ${USER_NAME} \
    && useradd -s /bin/bash -u ${USER_ID} -g ${GROUP_ID} -m ${USER_NAME} \
    && echo "${USER_NAME} ALL=(ALL) NOPASSWD:ALL" > /etc/sudoers.d/${USER_NAME} \
    && chmod 0440 /etc/sudoers.d/${USER_NAME}

RUN chown -R ${USER_NAME}:${USER_NAME} /var/www/html

RUN printf '%s\n' \
    '<Directory /workspace>' \
    '    Options Indexes FollowSymLinks' \
    '    AllowOverride None' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/workspace.conf \
    && a2enconf workspace
