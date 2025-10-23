# 🏛️ Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé

## 📋 Sobre o Projeto

Sistema web completo em PHP para facilitar a organização e divulgação de eventos sociais e voluntários em uma comunidade local, centralizando informações sobre ações, campanhas e reuniões.

## 🚀 Funcionalidades

### ✅ Área Pública
- Visualização de lista com todos os eventos agendados
- Exibição dos detalhes completos de cada evento
- API REST para integração com frontend React

### ✅ Área Administrativa (Organizadores)
- Autenticação segura com tokens
- Cadastro de novos eventos
- Edição de eventos existentes
- Exclusão de eventos
- CRUD completo de eventos

## 🛠️ Tecnologias

- **Backend**: PHP 7.4+ (puro, sem frameworks)
- **Banco de Dados**: MySQL 5.7+
- **Autenticação**: Tokens JWT simplificados
- **Segurança**: PDO com prepared statements
- **API**: REST com respostas em JSON

## 📁 Estrutura do Projeto

```
portal-acoes-sociais/
├── api/
│   └── eventos.php          # CRUD completo de eventos
├── auth/
│   └── login.php           # Endpoint de login
├── config/
│   ├── database.php        # Configurações do banco
│   └── db.php             # Classe de conexão
├── database/
│   └── schema.sql         # Script de criação do banco
├── public/
│   └── index.php          # Lista pública de eventos
├── utils/
│   └── Response.php       # Padronização de respostas
├── install.php            # Instalador automático
└── README.md              # Este arquivo
```

## ⚙️ Instalação Rápida

### 1. Pré-requisitos
- PHP 7.4+
- MySQL 5.7+
- Apache com mod_rewrite
- XAMPP, WAMP, MAMP ou similar

### 2. Instalação Automática
1. Coloque os arquivos na pasta do servidor (htdocs, www, etc.)
2. Acesse: `http://localhost/portal-acoes-sociais/install.php`
3. Siga as instruções na tela
4. Pronto! 🎉

### 3. Credenciais Padrão
- **Email**: `admin@portalacoes.com`
- **Senha**: `password`

## 📡 Endpoints da API

### 🔐 Autenticação

#### POST `/auth/login.php`
```json
{
  "email": "admin@portalacoes.com",
  "senha": "password"
}
```

**Resposta:**
```json
{
  "success": true,
  "message": "Login realizado com sucesso",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
      "id": 1,
      "nome": "Administrador",
      "email": "admin@portalacoes.com"
    }
  }
}
```

### 🌐 Eventos Públicos

#### GET `/public/index.php`
Lista todos os eventos públicos.

```json
{
  "success": true,
  "data": {
    "eventos": [
      {
        "id": 1,
        "titulo": "Campanha de Doação de Alimentos",
        "descricao": "Arrecadação de alimentos não perecíveis",
        "data_evento": "2024-11-15",
        "hora_evento": "09:00",
        "local_evento": "Praça Central de Parobé",
        "organizador_nome": "Administrador",
        "data_formatada": "15/11/2024",
        "hora_formatada": "09:00"
      }
    ],
    "total": 3
  }
}
```

### 🔧 Eventos (CRUD - Requer Autenticação)

#### GET `/api/eventos.php`
Lista eventos (com token).

**Headers:**
```
Authorization: Bearer <token>
```

#### POST `/api/eventos.php`
Cria novo evento.

**Headers:**
```
Authorization: Bearer <token>
Content-Type: application/json
```

**Body:**
```json
{
  "titulo": "Novo Evento",
  "descricao": "Descrição do evento",
  "data_evento": "2024-12-15",
  "hora_evento": "14:30",
  "local_evento": "Local do evento"
}
```

#### PUT `/api/eventos.php?id=1`
Atualiza evento existente.

#### DELETE `/api/eventos.php?id=1`
Exclui evento.

## 🌐 Exemplos JavaScript

### Fetch API

```javascript
// Login
const login = async (email, senha) => {
  const response = await fetch('/auth/login.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, senha })
  });
  const data = await response.json();
  if (data.success) {
    localStorage.setItem('token', data.data.token);
    return data.data.user;
  }
  throw new Error(data.message);
};

// Listar eventos públicos
const getEventos = async () => {
  const response = await fetch('/public/index.php');
  const data = await response.json();
  return data.data.eventos;
};

// Criar evento (autenticado)
const criarEvento = async (evento) => {
  const token = localStorage.getItem('token');
  const response = await fetch('/api/eventos.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify(evento)
  });
  const data = await response.json();
  if (!data.success) throw new Error(data.message);
  return data.data;
};
```

### Axios

```javascript
// Configurar interceptor
axios.interceptors.request.use(config => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Usar a API
const eventos = await axios.get('/public/index.php');
const novoEvento = await axios.post('/api/eventos.php', eventoData);
```

## 🔒 Segurança

- ✅ **SQL Injection**: Prevenido com PDO e prepared statements
- ✅ **XSS**: Sanitização de dados
- ✅ **Autenticação**: Tokens JWT
- ✅ **CORS**: Configurado para desenvolvimento
- ✅ **Validação**: Validação de dados de entrada

## 🧪 Teste da API

Após a instalação, acesse:
- **Teste automático**: `/test/test_api.php` (se disponível)
- **Eventos públicos**: `/public/index.php`
- **Login**: POST para `/auth/login.php`

## 🚀 Integração com React

```jsx
// Exemplo de componente React
import { useState, useEffect } from 'react';

function EventosList() {
  const [eventos, setEventos] = useState([]);

  useEffect(() => {
    fetch('/public/index.php')
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          setEventos(data.data.eventos);
        }
      });
  }, []);

  return (
    <div>
      <h1>Eventos da Comunidade</h1>
      {eventos.map(evento => (
        <div key={evento.id}>
          <h3>{evento.titulo}</h3>
          <p>{evento.descricao}</p>
          <p>📅 {evento.data_formatada} às {evento.hora_formatada}</p>
          <p>📍 {evento.local_evento}</p>
        </div>
      ))}
    </div>
  );
}
```

## 📞 Suporte

Para dúvidas ou suporte:
- Email: admin@portalacoes.com
- Verifique os logs de erro do PHP/Apache

## 📄 Licença

Este projeto está sob a licença MIT.

---

**🏛️ Portal de Ações Sociais Comunitárias do Bairro Centro – Parobé**  
*Facilitando a organização e divulgação de eventos sociais e voluntários na comunidade.*

