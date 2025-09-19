# Sistema de Chamados Interno - NUTIC-SVO

![PHP](https://img.shields.io/badge/PHP-5.6%2B-blue.svg)
![MariaDB](https://img.shields.io/badge/MariaDB-10.1%2B-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

Um sistema de help desk simples e funcional, desenvolvido para gestão de chamados internos do setor de T.I. , otimizado para rodar em um ambiente de servidor local com XAMPP.

## 🚀 Funcionalidades

O sistema foi projetado para ser prático e atender às necessidades essenciais de um setor de suporte:

### Painel do Usuário
- **Login Automático:** Captura o nome de usuário da máquina Windows para identificação.
- **Visualização Própria:** O usuário visualiza apenas os chamados abertos por ele.
- **Layout Organizado:** Separação clara entre chamados "Em Andamento" e "Encerrados".
- **Abertura de Chamados:** Formulário simples para criar novos chamados com título, descrição e anexo de imagens.
- **Atualização em Tempo Real:** A lista de chamados do usuário é atualizada automaticamente quando o suporte responde, com destaque visual para o chamado modificado que sobe para o topo da lista.
- **Interação:** O usuário pode acompanhar o histórico de conversas e responder ao técnico na página de detalhes do chamado.

### Painel do Administrador (NUTIC-SVO)
- **Visão Geral:** Acesso a todos os chamados abertos e resolvidos.
- **Gestão de Status:** O administrador pode alterar o status de um chamado para "Aberto", "Pendente" ou "Fechado".
- **Interação Direta:** Comunicação com o usuário através de um histórico de mensagens dentro de cada chamado.
- **Atualização em Tempo Real:** Novos chamados aparecem no painel do admin automaticamente, sem necessidade de recarregar a página.
- **Geração de Relatórios:** Uma página dedicada para gerar relatórios profissionais com filtros por:
    - Usuário
    - Máquina (Hostname)
    - Período (Data de início e fim)
- **Análise de SLA:** O relatório calcula e exibe o tempo de atendimento de cada chamado encerrado e a média geral do período filtrado.

## 🛠️ Tecnologias e Versões

- **Backend:** **PHP 5.6+** (O código foi ajustado para ser compatível com versões mais antigas e amplamente utilizadas).
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla JS)
- **Banco de Dados:** **MariaDB 10.1+** / **MySQL 5.6+**
- **Servidor:** Apache (via XAMPP)

## ⚙️ Instalação e Configuração

Siga os passos abaixo para instalar e rodar o projeto em um ambiente local.

### Pré-requisitos
- Ter o **XAMPP** instalado, garantindo que a versão do PHP seja 5.6 ou superior.

### Passos
1.  **Clone o Repositório**
  
    Ou baixe o arquivo ZIP e extraia o conteúdo.

2.  **Mova os Arquivos**
    - Mova a pasta do projeto para dentro do diretório `htdocs` da sua instalação do XAMPP (ex: `C:\xampp\htdocs\suporte`).

3.  **Inicie o XAMPP**
    - Abra o painel de controle do XAMPP e inicie os serviços **Apache** e **MySQL**.

4.  **Crie o Banco de Dados**
    - Acesse `http://localhost/phpmyadmin` no seu navegador.
    - Crie um novo banco de dados chamado `nutic_chamados`.
    - Clique no banco recém-criado e vá para a aba **"SQL"**.
    - Copie e execute o script SQL abaixo para criar as tabelas:
    ```sql
    CREATE TABLE `chamados` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `usuario_login` varchar(100) NOT NULL,
      `hostname` varchar(150) DEFAULT NULL,
      `titulo` varchar(255) NOT NULL,
      `descricao` text NOT NULL,
      `anexo_path` varchar(255) DEFAULT NULL,
      `status` enum('Aberto','Pendente','Fechado') NOT NULL DEFAULT 'Aberto',
      `data_abertura` timestamp NOT NULL DEFAULT current_timestamp(),
      `data_ultima_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      `data_fechamento` datetime DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    CREATE TABLE `interacoes` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `chamado_id` int(11) NOT NULL,
      `autor` varchar(100) NOT NULL,
      `mensagem` text NOT NULL,
      `data_interacao` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`),
      KEY `chamado_id` (`chamado_id`),
      CONSTRAINT `interacoes_ibfk_1` FOREIGN KEY (`chamado_id`) REFERENCES `chamados` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ```

5.  **Configuração da Conexão**
    - O arquivo `config.php` já está configurado para as credenciais padrão do XAMPP (usuário `root`, sem senha). Se as suas forem diferentes, ajuste este arquivo.

6.  **Permissões da Pasta**
    - Certifique-se de que a pasta `uploads/` dentro do projeto tenha permissão de escrita para que o servidor Apache possa salvar os arquivos de anexo.

## 📖 Como Usar

-   **Usuário Comum:** Acessa o sistema pela URL base: `http://localhost/suporte/`.
-   **Administrador (NUTIC-SVO):** Acessa o painel de administração diretamente pela URL: `http://localhost/suporte/painel_admin.php`. Para gerar relatórios, clique no botão correspondente dentro do painel.

## 📄 Licença

Este projeto está sob a licença MIT.

---
Desenvolvido por **Gleilson Pedro**.