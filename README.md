# Sistema de Gestão de RH

Projeto desenvolvido para portfólio, utilizando HTML, CSS, JavaScript e PHP.

Este sistema tem como objetivo gerenciar informações de colaboradores, cargos, departamentos, ponto, férias e outros módulos essenciais de Recursos Humanos.

## Estrutura do Projeto
app
├── config
│    └── conexao.php
├── controllers
│    ├── ColaboradoresController.php
│    └── CargosController.php
├── views
│    ├── home.php
│    ├── 404.php
│    ├── layout
│    │     └── layout.php
│    ├── colaboradores.php
│    ├── colaboradores_cadastrar.php
│    ├── colaboradores_editar.php
│    ├── colaboradores_excluir.php
│    ├── colaboradores_salvar.php
│    ├── colaboradores_atualizar.php
│    ├── cargos.php
│    ├── cargos_cadastrar.php
│    ├── cargos_editar.php
│    ├── cargos_excluir.php
│    ├── cargos_salvar.php
│    └── cargos_atualizar.php
index.php


---

## 🚦 Roteamento

O arquivo `index.php` controla todas as rotas do sistema:

```php
$page = $_GET['page'] ?? 'home';
$viewPath = __DIR__ . "/app/views/{$page}.php";

if (!file_exists($viewPath)) {
    $viewPath = __DIR__ . "/app/views/404.php";
}

require $layout;


🧠 Banco de Dados
Tabela: colaboradores
CREATE TABLE colaboradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    telefone VARCHAR(20),
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

Tabela: cargos
CREATE TABLE cargos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

👥 Módulo de Colaboradores
Funcionalidades:
Listar colaboradores

Cadastrar novo colaborador

Editar colaborador

Excluir colaborador

Exibir últimos cadastrados na Home

Controller:
ColaboradoresController.php contém:

listar()

salvar()

buscarPorId()

atualizar()

excluir()

ultimoCadastro()

🧱 Módulo de Cargos
Funcionalidades:
Listar cargos

Cadastrar cargo

Editar cargo

Excluir cargo

Controller:
CargosController.php contém:

listar()

salvar()

buscarPorId()

atualizar()

excluir()

🏠 Home (Dashboard)
A Home exibe:

Total de colaboradores

Últimos colaboradores cadastrados

Data/hora do último cadastro

Acessos rápidos

Informações gerais do sistema


⚙️ Como Executar o Projeto
1. Clonar o repositório
bash
git clone https://github.com/SEU_USUARIO/sistema-gestao-rh.git
2. Mover para o diretório do servidor
Exemplo no LAMPP:

Código
/opt/lampp/htdocs/sistema_gestao_rh
3. Importar o banco de dados
Crie um banco no MySQL
crie as tabelas manualmente usando os comandos acima

4. Configurar conexão
Edite o arquivo:

Código
app/config/conexao.php
5. Acessar no navegador
Código
http://localhost/sistema_gestao_rh

📄 Licença
Projeto livre para estudo, modificação e evolução.

✨ Autor
Jussielson  
Desenvolvedor em evolução, construindo projetos reais para portfólio.