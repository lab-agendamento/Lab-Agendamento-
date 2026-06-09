PROJETO P.I — SISTEMA DE AGENDAMENTO DO LABORATÓRIO

Curso: Técnico em Redes de Computadores
Módulo: 1º módulo
Equipe: 6 integrantes
Tecnologias utilizadas:
- HTML
- CSS
- Bootstrap
- PHP

--------------------------------------------------
1. OBJETIVO DO PROJETO
--------------------------------------------------

O objetivo do projeto é desenvolver um sistema web simples para organização e agendamento dos computadores do laboratório de informática da escola.

O sistema foi criado para permitir:
- visualizar computadores disponíveis;
- reservar computadores;
- cancelar reservas;
- organizar horários;
- melhorar o controle do laboratório.

Além disso, o projeto também tem como objetivo principal ensinar:
- lógica de programação;
- desenvolvimento web;
- trabalho em equipe;
- organização de projetos;
- uso de PHP;
- estruturação de sistemas.

--------------------------------------------------
2. MOTIVAÇÃO DO PROJETO
--------------------------------------------------

A equipe decidiu desenvolver um sistema de agendamento porque o laboratório de informática necessita de uma forma mais organizada de controle de uso dos computadores.

O projeto também serve como prática real de programação para os integrantes da equipe.

--------------------------------------------------
3. PLANEJAMENTO INICIAL
--------------------------------------------------

Inicialmente o projeto seria mais complexo, contendo:
- múltiplas páginas;
- sistema completo em JSON;
- estrutura maior de pastas;
- planejamento para banco de dados;
- funcionalidades futuras.

Porém, durante o desenvolvimento, a equipe percebeu que:
- os integrantes ainda possuem nível iniciante;
- alguns membros tiveram dificuldade em acompanhar;
- seria melhor focar em um sistema funcional e simples.

Então o escopo foi reduzido propositalmente para:
- facilitar o aprendizado;
- evitar excesso de complexidade;
- garantir entrega funcional;
- melhorar organização.

--------------------------------------------------
4. ESTRUTURA FINAL DO MÓDULO 1
--------------------------------------------------

O sistema foi desenvolvido inicialmente em apenas 1 arquivo PHP:

- PI.php

A decisão foi tomada para:
- simplificar manutenção;
- facilitar entendimento;
- reduzir dificuldade técnica;
- permitir foco em lógica.

--------------------------------------------------
5. FUNCIONALIDADES IMPLEMENTADAS
--------------------------------------------------

O sistema atualmente possui:

[✓] Visualização dos computadores
[✓] Sistema de reserva
[✓] Sistema de cancelamento
[✓] Alteração visual de status
[✓] Uso de Bootstrap
[✓] Interface responsiva básica
[✓] Armazenamento temporário usando SESSION
[✓] Exibição das reservas realizadas

--------------------------------------------------
6. COMO O SISTEMA FUNCIONA
--------------------------------------------------

O sistema utiliza:
- PHP
- SESSION
- arrays associativos

Os computadores são armazenados em um array:

Exemplo:

PC01
PC02
PC03
PC04

Quando um computador está:
- disponível → aparece verde;
- reservado → aparece vermelho.

O usuário pode:
1. selecionar um computador;
2. preencher formulário;
3. realizar reserva;
4. visualizar reserva;
5. cancelar reserva.

--------------------------------------------------
7. TECNOLOGIAS UTILIZADAS
--------------------------------------------------

HTML:
Utilizado para estrutura da página.

CSS:
Utilizado para estilização.

Bootstrap:
Utilizado para:
- layout;
- responsividade;
- componentes visuais;
- botões;
- organização da interface.

PHP:
Utilizado para:
- lógica do sistema;
- processamento de formulário;
- controle das reservas;
- manipulação de arrays;
- SESSION.

--------------------------------------------------
8. CONCEITOS APRENDIDOS
--------------------------------------------------

Durante o projeto a equipe praticou:

- if / else
- foreach
- arrays
- GET
- POST
- formulários HTML
- SESSION
- Bootstrap
- lógica de programação
- organização de interface
- separação de responsabilidades

--------------------------------------------------
9. ORGANIZAÇÃO DA EQUIPE
--------------------------------------------------

A equipe foi dividida da seguinte forma:

Front-end:
- responsável pelo layout;
- Bootstrap;
- HTML;
- CSS.

Back-end:
- responsável pela lógica PHP;
- reservas;
- validações;
- SESSION.

Organização:
- Trello;
- planejamento;
- tarefas;
- documentação.

--------------------------------------------------
10. GERENCIAMENTO DO PROJETO
--------------------------------------------------

A equipe utilizou Trello para organização.

As colunas utilizadas foram:

- Backlog
- A Fazer
- Em andamento
- Concluído
- Travado
- Final

Isso ajudou no:
- controle das tarefas;
- divisão da equipe;
- acompanhamento do desenvolvimento.

--------------------------------------------------
11. DIFICULDADES ENCONTRADAS
--------------------------------------------------

Durante o projeto a equipe encontrou dificuldades em:

- lembrar sintaxe PHP;
- lógica de programação;
- divisão de tarefas;
- organização;
- trabalho em equipe;
- entendimento de algumas funcionalidades.

Também houve dificuldade porque parte da equipe ainda possui pouca experiência prática.

--------------------------------------------------
12. DECISÕES TÉCNICAS IMPORTANTES
--------------------------------------------------

A equipe decidiu:
- simplificar o projeto;
- evitar complexidade excessiva;
- focar no funcionamento;
- utilizar SESSION ao invés de banco de dados;
- utilizar Bootstrap para facilitar interface.

Essas decisões foram tomadas para:
- melhorar aprendizado;
- reduzir erros;
- facilitar manutenção;
- garantir conclusão do módulo.

--------------------------------------------------
13. MELHORIAS FUTURAS
--------------------------------------------------

A equipe pretende adicionar futuramente:

- JSON para histórico de reservas;
- banco de dados MySQL;
- login;
- níveis de acesso;
- painel administrativo;
- calendário;
- relatórios;
- validações melhores;
- melhorias visuais;
- responsividade avançada.

--------------------------------------------------
14. CONCLUSÃO
--------------------------------------------------

O projeto permitiu que a equipe desenvolvesse conhecimentos importantes em programação web e lógica de sistemas.

Mesmo sendo um sistema simples, o projeto ajudou os integrantes a entender:
- estrutura de aplicações;
- desenvolvimento em equipe;
- organização de código;
- pensamento lógico;
- funcionamento básico de sistemas reais.

O projeto também servirá como base para evolução nos próximos módulos
 do curso.

--------------------------------------------------
20. FUNCIONALIDADES ADICIONAIS IMPLEMENTADAS
--------------------------------------------------

Após o desenvolvimento inicial, a equipe implementou melhorias:

20.1 PÁGINA DE HISTÓRICO (historico.php)
- Exibe todas as reservas realizadas (ativas e finalizadas)
- Cards com estatísticas (total reservas, PCs usados, turmas atendidas)
- Tabela com protocolo, PC, nome, turma, horário e data
- Filtros em tempo real sem recarregar página

20.2 PROTOCOLO DE RESERVA
- Cada reserva recebe um número único (LAB-1000 a LAB-9999)
- O protocolo identifica cada agendamento individualmente

20.3 TURMAS DISPONÍVEIS
- Redes (1º, 2º e 3º módulo - A/B)
- Logística (1º, 2º e 3º módulo - A/B)
- Administração (1º, 2º e 3º módulo - A/B)

20.4 ARMAZENAMENTO PERMANENTE
- Sistema salva todas as reservas em historico.json
- Mesmo reiniciando o servidor, o histórico é mantido

--------------------------------------------------
21. LIÇÕES APRENDIDAS COM AS CORREÇÕES
--------------------------------------------------

Durante o desenvolvimento, a equipe aprendeu:

- Importância de validar se array key existe (isset())
- Nunca colocar elementos visuais dentro do <head>
- Verificar se arquivo existe antes de ler (file_exists())
- Usar htmlspecialchars() para prevenir XSS
- Separar lógica de apresentação
- Testar cenários de erro (arquivo vazio, JSON inválido)

--------------------------------------------------
22. STATUS ATUAL DO PROJETO
--------------------------------------------------

Sistema funcionando com:
✓ 4 computadores (PC01 a PC04)
✓ Reservas com nome, turma e horário
✓ Cancelamento de reservas
✓ Histórico completo
✓ Filtros em tempo real
✓ Interface responsiva com Bootstrap
✓ Armazenamento em SESSION + JSON

Pendente para próximos módulos:
□ Banco de dados MySQL
□ Sistema de login
□ Painel administrativo
□ Reservas recorrentes
□ Notificações
□ Relatórios exportáveis