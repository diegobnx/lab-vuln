#!/bin/bash

echo "⚡ Quick Build - Dockerfile otimizado..."

# Para containers se estiverem rodando
docker-compose down 2>/dev/null || true

# Build normal (com cache otimizado)
echo "🔨 Building com cache otimizado..."
docker-compose build

# Sobe containers
echo "🚀 Subindo containers..."
docker-compose up -d

# Aguarda e testa
echo "⏳ Aguardando (5s)..."
sleep 5

# Teste rápido
RESPONSE=$(curl -s -w "%{http_code}" -o /dev/null http://localhost:8081/)
if [ "$RESPONSE" = "200" ]; then
    echo "✅ Sistema funcionando! (HTTP $RESPONSE)"
    echo "🌐 Acesse: http://localhost:8081"
    echo "📝 Credenciais: alice@example.com / senha1"
else
    echo "❌ Problema detectado (HTTP $RESPONSE)"
    echo "💡 Tente usar './rebuild.sh' para build completo"
fi
