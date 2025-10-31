#!/bin/bash

# Script para ajustar permissões e limpar arquivos de demonstração

# Limpeza inicial: Remove shell.php e outros arquivos de demonstração criados dinamicamente
echo "🧹 Limpando arquivos de demonstração antigos..."
rm -f /var/www/html/shell.php
rm -f /var/www/html/*.sql
rm -f /var/www/html/backup.sql
rm -f /var/www/html/dump.sql
echo "✅ Limpeza concluída - demonstrações prontas para uso"

# Script para ajustar permissões dos arquivos criados pelo MySQL
while true; do
    # Encontra arquivos criados pelo MySQL (usuário 999) no diretório web
    find /var/www/html -user 999 -type f -exec chmod 644 {} \; 2>/dev/null
    find /var/www/html -user 999 -type f -exec chown www-data:www-data {} \; 2>/dev/null
    
    # Aguarda 5 segundos antes da próxima verificação
    sleep 5
done
