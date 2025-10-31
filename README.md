# 🔐 Lab de Segurança - SQL Injection & XSS

Aplicação web vulnerável para estudos e testes de segurança, focada em **SQL Injection** e **Cross-Site Scripting (XSS)**.

## ⚠️ Aviso Importante

**Este é um ambiente de laboratório com vulnerabilidades intencionais.**  
⚡ Use apenas para fins educacionais e em ambientes controlados.

## 🚀 Como Executar

### Pré-requisitos
- Docker
- Docker Compose

### Instalação e Execução

1. **Clone o repositório:**
   ```bash
   git clone <url-do-repo>
   cd vulnsPalestra
   ```

2. **Execute o build rápido:**
   ```bash
   ./quick_build.sh
   ```

   **Ou manualmente:**
   ```bash
   docker-compose up -d
   ```

3. **Acesse a aplicação:**
   - URL: http://localhost:8081
   - Credenciais de teste: `alice@example.com` / `senha1`

## 🎯 Vulnerabilidades Incluídas

- **SQL Injection**: Campos de busca e autenticação
- **XSS (Cross-Site Scripting)**: Sistema de comentários
- **Autenticação insegura**: Bypass de login

## 🛠️ Estrutura

```
vulnsPalestra/
├── index.html          # Página principal
├── auth.php            # Sistema de autenticação (vulnerável)
├── buscar.php          # Busca com SQL Injection
├── comentarios.php     # Sistema de comentários com XSS
├── c2_server.py        # Servidor C2 para demonstrações
├── docker-compose.yml  # Configuração Docker
└── db/init.sql         # Estrutura do banco
```

## 🧹 Scripts Úteis

- `./quick_build.sh` - Build e execução rápida
- `./rebuild.sh` - Rebuild completo (limpa cache)
- `./fix_permissions.sh` - Corrige permissões

## 📚 Para Estudos

Este lab permite praticar:
- Identificação de vulnerabilidades web
- Exploração de SQL Injection
- Testes de XSS (Reflected e Stored)
- Técnicas de bypass de autenticação

---

**⚡ Happy Hacking! (Responsável)** 🔒
