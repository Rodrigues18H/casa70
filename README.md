# 🏛️ Casa 70 — Sistema de Gestão de Eventos

Sistema web desenvolvido para a gestão de eventos da Casa 70, acompanhado de um website institucional para divulgação do espaço, dos seus serviços e dos eventos realizados.

O projeto procura centralizar os processos administrativos, facilitar o acompanhamento dos eventos e pagamentos, organizar os utilizadores e permitir a divulgação de conteúdos através de um site público integrado com o sistema de gestão.

---

## 📌 Sobre o Projeto

O **Casa 70 – Sistema de Gestão de Eventos** é uma aplicação web desenvolvida com o objetivo de modernizar e simplificar a gestão das atividades da Casa 70.

O projeto está dividido em duas componentes principais:

- **Sistema de Gestão:** área privada destinada aos responsáveis e funcionários, onde são realizadas as operações administrativas.
- **Website Institucional:** área pública destinada aos visitantes, onde podem conhecer a Casa 70, consultar os seus serviços e visualizar os eventos publicados.

As duas componentes estão integradas através de uma base de dados MySQL, permitindo que os conteúdos publicados no sistema de gestão sejam apresentados automaticamente no website.

## 🚀 Funcionalidades

### 1. Sistema de Gestão

- Autenticação e controlo de acesso.
- Gestão de utilizadores e permissões.
- Diferenciação entre Administrador Geral e Funcionários.
- Gestão de clientes (CRUD).
- Gestão de eventos (CRUD).
- Gestão de funcionários (CRUD).
- Gestão de pagamentos.
- Acompanhamento dos valores pagos e saldos dos eventos.
- Dashboard com indicadores de gestão.
- Sistema de notificações.
- Recuperação de palavra-passe através de código de recuperação.
- Proteção de palavras-passe utilizando `password_hash()`.
- Geração de relatórios mensais.
- Exportação de relatórios em PDF.

### 2. Website Institucional

- Página inicial com apresentação da Casa 70.
- Secção sobre a instituição.
- Apresentação dos serviços.
- Eventos em destaque.
- Página dedicada à listagem dos eventos publicados.
- Galeria dinâmica com as seis imagens mais recentes.
- Ligação para o Instagram da Casa 70.
- Secção de contactos.
- Acesso rápido ao WhatsApp.
- Menu de navegação responsivo.
- Animações ao fazer scroll.
- Visualização ampliada das imagens da galeria.

### 3. Integração entre o Sistema e o Website

O website está integrado com o sistema de gestão através da tabela `eventos_site`.

Os responsáveis podem:

- Selecionar um evento existente.
- Adicionar uma descrição.
- Fazer upload de imagens.
- Publicar ou ocultar eventos.
- Editar e excluir publicações.

As alterações são refletidas automaticamente nas páginas públicas, sem necessidade de modificar manualmente o código do website.

---

## 🛠️ Tecnologias Utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP | Lógica e processamento do sistema |
| MySQL | Gestão e armazenamento dos dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interatividade e animações |
| Bootstrap / CSS personalizado | Componentes e apresentação visual, conforme utilizado |
| Font Awesome | Ícones |
| Dompdf | Geração de relatórios PDF |
| XAMPP | Ambiente de desenvolvimento local |
| Composer | Gestão de dependências PHP |

---

## 📂 Estrutura do Projeto

```text
casa70/
│
├── admin/
│   ├── dashboard.php
│   ├── clientes.php
│   ├── eventos.php
│   ├── funcionarios.php
│   ├── usuarios.php
│   ├── pagamentos.php
│   ├── relatorios.php
│   ├── notificacao.php
│   └── eventos_site.php
│
├── config/
│   └── conexao.php
│
├── css/
│
├── js/
│
├── imagens/
│
├── uploads/
│   └── eventos/
│
├── site/
│   ├── home.php
│   ├── eventos.php
│   └── assets/
│       ├── css/
│       └── imagens/
│
└── index.php
```

*Nota: a estrutura acima apresenta os principais diretórios e exemplos de ficheiros. Outros ficheiros auxiliares podem existir no projeto.*

---

## 🗄️ Base de Dados

O sistema utiliza MySQL para armazenar e organizar as informações.

Entre as principais tabelas encontram-se:

- `usuarios` — informações dos utilizadores e respetivos níveis de acesso.
- `clientes` — informações dos clientes.
- `eventos` — dados dos eventos.
- `pagamentos` — informações financeiras dos eventos.
- `eventos_site` — informações e imagens destinadas à divulgação pública.

A tabela `eventos_site` permite manter os dados de divulgação separados dos dados administrativos dos eventos.

---

## ⚙️ Instalação e Configuração

### Pré-requisitos

Antes de executar o projeto, é necessário ter:

- XAMPP instalado.
- PHP.
- MySQL.
- Composer.
- Navegador atualizado.

### 1. Clonar o repositório

```bash
git clone URL_DO_REPOSITORIO
```

### 2. Colocar o projeto no XAMPP

Copiar a pasta `casa70` para:

```text
C:\xampp\htdocs\
```

### 3. Iniciar os serviços

Abrir o painel do XAMPP e iniciar:

- Apache
- MySQL

### 4. Configurar a base de dados

Aceder ao phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Criar uma base de dados com o nome utilizado na configuração do projeto e importar o ficheiro SQL da base de dados.

### 5. Configurar a conexão

Verificar o ficheiro:

```text
config/conexao.php
```

Configurar os dados de conexão do MySQL de acordo com o ambiente de execução.

### 6. Instalar dependências

Na raiz do projeto, executar:

```bash
composer install
```

### 7. Executar o projeto

Aceder através do navegador:

**Sistema de Gestão:**

```text
http://localhost/casa70/
```

**Website Institucional:**

```text
http://localhost/casa70/site/home.php
```

---

## Acesso ao Sistema para Testes

Para facilitar a avaliação e a demonstração do projecto, a base de dados disponibilizada contém dados fictícios, inseridos exclusivamente para testes. Nenhum dos registos deve ser considerado informação real de clientes ou funcionários.

### Como aceder ao sistema

1. Abra o site público da Casa 70.
2. Desça até ao rodapé da página.
3. Clique no **ícone de engrenagem (⚙)** para aceder à área de administração.
4. Na página de login, utilize as seguintes credenciais:

| Campo | Credencial |
|---|---|
| E-mail | `boss@gmail.com` |
| Palavra-passe | `adm1234` |
| Código de recuperação | `E11899B5` |

Estas credenciais destinam-se exclusivamente à demonstração e aos testes do sistema.

---

## 🔐 Segurança

O projeto implementa mecanismos básicos de segurança, incluindo:

- Autenticação através de sessões PHP.
- Controlo de permissões por tipo de utilizador.
- Armazenamento de palavras-passe com `password_hash()`.
- Verificação de credenciais através de `password_verify()`.
- Recuperação de palavra-passe através de códigos de recuperação.

---

## 📱 Responsividade

O website institucional foi desenvolvido para permitir a navegação em diferentes dispositivos, incluindo:

- Computadores.
- Tablets.
- Smartphones.

---

## 🎯 Objetivos do Projeto

- Digitalizar os processos de gestão de eventos da Casa 70.
- Facilitar o controlo de clientes, funcionários e eventos.
- Melhorar o acompanhamento dos pagamentos.
- Automatizar a geração de relatórios.
- Centralizar a gestão de conteúdos institucionais.
- Melhorar a divulgação dos serviços e eventos da Casa 70.

---

## 👨‍💻 Desenvolvimento

Projeto académico desenvolvido no âmbito da formação em Tecnologias de Informação, com o objetivo de aplicar conhecimentos de programação, desenvolvimento web, bases de dados e análise de sistemas na resolução de uma necessidade real.

**Projeto:** Casa 70 — Sistema de Gestão de Eventos.

**Estado:** Em desenvolvimento.

---

## 📄 Licença

Projeto desenvolvido para fins académicos e para apresentação da solução de gestão de eventos da Casa 70.