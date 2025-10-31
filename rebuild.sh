#!/bin/bash

echo "🔄 Fazendo rebuild completo do sistema..."

# Para containers
echo "⏸️  Parando containers..."
docker-compose down

# Remove TUDO relacionado ao projeto
echo "🧹 Limpando cache Docker..."
docker images | grep vulnspalestra | awk '{print $3}' | xargs docker rmi -f 2>/dev/null || true
docker system prune -f
docker builder prune -f

# Remove volume do banco para garantir execução do init.sql
echo "🗃️  Removendo volume do banco para garantir recriação..."
docker volume rm vulnspalestra_db_data 2>/dev/null || echo "Volume do banco não existia"

# Force timestamp update nos arquivos principais
echo "⏰ Atualizando timestamps..."
touch *.html *.php

# Build sem cache com pull forçado
echo "🔨 Rebuilding sem cache..."
docker-compose build --no-cache --pull --force-rm

# Sobe containers
echo "🚀 Subindo containers..."
docker-compose up -d

# Aguarda containers ficarem prontos
echo "⏳ Aguardando containers inicializarem..."
sleep 8

# Testa se está funcionando
echo "🧪 Testando sistema..."
RESPONSE=$(curl -s -w "%{http_code}" -o /tmp/test_response http://localhost:8081/)

if [ "$RESPONSE" = "200" ]; then
    TITLE=$(grep -o '<title>[^<]*' /tmp/test_response | sed 's/<title>//')
    echo "✅ Sistema funcionando! Título: $TITLE"
    
    if [[ "$TITLE" == *"Login"* ]]; then
        echo "🎯 Página de login carregada corretamente!"
    else
        echo "⚠️  Atenção: Título não contém 'Login'"
    fi
    
    # Testa se auth.php está funcionando
    echo "🔐 Testando autenticação..."
    AUTH_RESPONSE=$(curl -s -w "%{http_code}" -o /tmp/auth_test -X POST -d "email=alice@example.com&senha=senha1" http://localhost:8081/auth.php 2>/dev/null | tail -c 3)
    
    if [ "$AUTH_RESPONSE" = "200" ] && grep -q "success" /tmp/auth_test 2>/dev/null; then
        echo "✅ Sistema de autenticação funcionando!"
    else
        echo "⚠️  Atenção: Problema na autenticação (HTTP $AUTH_RESPONSE)"
        echo "📝 Resposta: $(head -3 /tmp/auth_test 2>/dev/null || echo 'Sem resposta')"
    fi
    
else
    echo "❌ Erro: Sistema não está respondendo (HTTP $RESPONSE)"
fi

# Cleanup
rm -f /tmp/test_response /tmp/auth_test

echo "🎉 Deploy finalizado!"
echo "📝 Credenciais: alice@example.com / senha1"
echo "🌐 Acesse: http://localhost:8081"
