FROM php:8.2-apache

# Habilita mod_rewrite (se precisar no futuro) e instala extensões
RUN a2enmod rewrite \
  && docker-php-ext-install mysqli pdo pdo_mysql

# Define timezone (opcional)
ENV TZ=America/Sao_Paulo

# Ajusta permissões básicas do docroot
WORKDIR /var/www/html

# Remove arquivos padrão do Apache
RUN rm -rf /var/www/html/*

# Copia arquivos HTML (páginas principais)
COPY index.html app.html /var/www/html/

# ✅ OFFLINE: Copia assets locais (CSS, JS, Fontes)
COPY assets/ /var/www/html/assets/

# Copia arquivos PHP de autenticação e sessão
COPY auth.php check_session.php logout.php auth_guard.php /var/www/html/

# Copia arquivos PHP de busca (já existentes)
COPY buscar.php buscar_seguro.php inserir.php inserir_seguro.php /var/www/html/

# Copia arquivos PHP do sistema de comentários
COPY comentarios.php comentarios_seguro.php /var/www/html/
COPY publicar_comentario.php publicar_comentario_seguro.php /var/www/html/
COPY deletar_comentario.php deletar_comentario_seguro.php /var/www/html/

# Cria diretórios necessários e arquivos opcionais
RUN mkdir -p /var/www/html/files/ && \
    touch /var/www/html/payloads.txt && \
    echo "📁 Diretórios e arquivos opcionais criados"

# Verifica se todos os arquivos críticos estão presentes
RUN ls -la /var/www/html/ && \
    echo "🔍 Verificando arquivos críticos..." && \
    test -f /var/www/html/index.html && echo "✅ index.html OK" || echo "❌ index.html MISSING" && \
    test -f /var/www/html/app.html && echo "✅ app.html OK" || echo "❌ app.html MISSING" && \
    test -f /var/www/html/auth.php && echo "✅ auth.php OK" || echo "❌ auth.php MISSING" && \
    test -f /var/www/html/comentarios.php && echo "✅ comentarios.php OK" || echo "❌ comentarios.php MISSING" && \
    test -f /var/www/html/deletar_comentario.php && echo "✅ deletar_comentario.php OK" || echo "❌ deletar_comentario.php MISSING" && \
    echo "📁 Arquivos verificados!"

# Criar flags para gamificação
RUN echo '{DMLAB}SYSTEM_ROOT_FLAG' > /flag.txt && \
    echo '{DMLAB}WEB_DIRECTORY_FLAG' > /var/www/html/flag.txt && \
    echo '{DMLAB}HIDDEN_FLAG' > /var/www/html/.hidden_flag && \
    echo '{DMLAB}CONFIG_FLAG' > /etc/flag.txt && \
    echo '{DMLAB}TMP_FLAG' > /tmp/flag.txt && \
    chmod 644 /flag.txt /var/www/html/flag.txt /var/www/html/.hidden_flag /etc/flag.txt /tmp/flag.txt

# Configurar permissões para simular ambiente real
RUN chmod 755 /var/www/html && \
    chown -R www-data:www-data /var/www/html && \
    chmod -R 644 /var/www/html/* && \
    find /var/www/html -type d -exec chmod 755 {} \; && \
    # Permite que MySQL (usuário 999) escreva no diretório web (mais realista)
    chmod 775 /var/www/html && \
    chgrp www-data /var/www/html

# Copiar e configurar script de correção de permissões
COPY fix_permissions.sh /usr/local/bin/fix_permissions.sh
RUN chmod +x /usr/local/bin/fix_permissions.sh

# Executar script de correção de permissões em background
# NOTA: O fix_permissions.sh remove automaticamente shell.php e outros arquivos 
#       de demonstração a cada inicialização, garantindo que as demos SQL Injection funcionem
CMD ["sh", "-c", "/usr/local/bin/fix_permissions.sh & apache2-foreground"]

EXPOSE 80

