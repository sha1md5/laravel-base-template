FROM ubuntu:24.04 AS base-base-api

ENV DEBIAN_FRONTEND=noninteractive
ENV TERM=xterm-256color

ARG USER_ID=1000
ARG GROUP_ID=1000
ENV TZ=UTC
ARG LOCALE=en_US
ARG LANG="${LOCALE}.UTF-8"
ENV NVM_DIR=/usr/local/nvm
ENV PATH=$NVM_DIR/versions/node/default/bin:$PATH

WORKDIR /var/www/html

# ── Timezone ──
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# ── Locale ──
RUN apt-get update && apt-get install -y locales \
    && locale-gen "${LOCALE}" "${LOCALE}.UTF-8" \
    && update-locale LANG="${LOCALE}.UTF-8"

# ── System packages + Ondřej PHP PPA ──
RUN mkdir -p /etc/apt/keyrings \
    && apt-get install -y \
        gnupg gosu curl ca-certificates zip unzip git supervisor \
        sqlite3 libcap2-bin libpng-dev dnsutils librsvg2-bin dos2unix \
        cron nano htop procps net-tools mysql-client pandoc wkhtmltopdf \
    && curl -sS 'https://keyserver.ubuntu.com/pks/lookup?op=get&search=0x14aa40ec0831756756d7f66c4f4ea0aae5267a6c' \
        | gpg --dearmor | tee /etc/apt/keyrings/ppa_ondrej_php.gpg > /dev/null \
    && echo "deb [signed-by=/etc/apt/keyrings/ppa_ondrej_php.gpg] https://ppa.launchpadcontent.net/ondrej/php/ubuntu noble main" \
        > /etc/apt/sources.list.d/ppa_ondrej_php.list

RUN git config --global --add safe.directory /var/www/html

# ── PHP 8.4 CLI + FPM + Extensions ──
RUN apt-get update && apt-get install -y php8.4-cli php8.4-fpm \
        php8.4-mysql php8.4-sqlite3 php8.4-redis php8.4-gmp php8.4-mbstring php8.4-ssh2 \
        php8.4-curl php8.4-gd php8.4-igbinary \
        php8.4-xml php8.4-zip php8.4-bcmath php8.4-intl php8.4-readline \
        php8.4-opcache php8.4-excimer

# ── Composer ──
RUN curl -sLS https://getcomposer.org/installer | php -- --install-dir=/usr/bin/ --filename=composer

# ── Laravel Installer ──
RUN COMPOSER_HOME=/usr/local/composer composer global require laravel/installer \
    && ln -s /usr/local/composer/vendor/bin/laravel /usr/local/bin/laravel

# ── User setup ──
RUN userdel -r ubuntu 2>/dev/null || true \
    && groupmod -g ${GROUP_ID} www-data || true \
    && usermod -u ${USER_ID} -g ${GROUP_ID} -d /home/www-data -s /bin/bash www-data \
    && mkdir -p /home/www-data /home/www-data/.ssh /var/www/html /var/run/php /run/php /var/log/php \
    && chmod 700 /home/www-data/.ssh \
    && chown -R www-data:www-data /home/www-data /var/www/html /var/run/php /run/php /var/log/php

# ── NVM + Node LTS ──
RUN mkdir -p $NVM_DIR \
    && curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.1/install.sh | bash \
    && . $NVM_DIR/nvm.sh \
    && nvm install --lts \
    && nvm alias default lts/* \
    && nvm use default \
    && npm install -g npm@latest \
    && ln -sf "$(nvm which default | xargs dirname | xargs dirname)" $NVM_DIR/versions/node/default

# ── NVM in bash (root + www-data) ──
RUN echo '' >> /root/.bashrc \
    && echo 'export NVM_DIR="/usr/local/nvm"' >> /root/.bashrc \
    && echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> /root/.bashrc \
    && echo '' >> /home/www-data/.bashrc \
    && echo 'export NVM_DIR="/usr/local/nvm"' >> /home/www-data/.bashrc \
    && echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> /home/www-data/.bashrc \
    && echo 'export NVM_DIR="/usr/local/nvm"' >> /etc/bash.bashrc \
    && echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> /etc/bash.bashrc \
    && chown www-data:www-data /home/www-data/.bashrc

# ── Development target ──
FROM base-base-api AS dev-base-api

RUN apt-get install -y php8.4-xdebug php8.4-pcov && phpdismod xdebug

# ── Zsh + Oh My Zsh (root + www-data) ──
RUN apt-get install -y zsh \
    && chsh -s /usr/bin/zsh root \
    && chsh -s /usr/bin/zsh www-data \
    && sh -c "$(curl -fsSL https://raw.githubusercontent.com/ohmyzsh/ohmyzsh/master/tools/install.sh)" "" --unattended \
    && sed -i 's/ZSH_THEME="robbyrussell"/ZSH_THEME="simple"/' /root/.zshrc \
    && su - www-data -s /bin/sh -c \
        'sh -c "$(curl -fsSL https://raw.githubusercontent.com/ohmyzsh/ohmyzsh/master/tools/install.sh)" "" --unattended' \
    && sed -i 's/ZSH_THEME="robbyrussell"/ZSH_THEME="simple"/' /home/www-data/.zshrc \
    && echo '' >> /root/.zshrc \
    && echo 'export NVM_DIR="/usr/local/nvm"' >> /root/.zshrc \
    && echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> /root/.zshrc \
    && echo '' >> /home/www-data/.zshrc \
    && echo 'export NVM_DIR="/usr/local/nvm"' >> /home/www-data/.zshrc \
    && echo '[ -s "$NVM_DIR/nvm.sh" ] && \. "$NVM_DIR/nvm.sh"' >> /home/www-data/.zshrc \
    && chown www-data:www-data /home/www-data/.zshrc

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# ── First-boot bootstrap (composer/npm install, migrate, key:generate, …) ──
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
