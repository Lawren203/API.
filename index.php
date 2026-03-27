<?php

// chama o roteador e o controller
require_once 'router.php';
require_once 'controllers/alunoController.php';

// cria o router
$router = new Router();

// registra rotas da API
$router->get('/alunos', 'AlunoController@index'); // pegar todos os alunos
$router->get('/alunos/{id}', 'AlunoController@show'); // pegar aluno por id
$router->post('/alunos', 'AlunoController@store'); // criar aluno
$router->put('/alunos/{id}', 'AlunoController@update'); // atualizar aluno
$router->delete('/alunos/{id}', 'AlunoController@destroy'); // deletar aluno

// roda o router
$router->run();