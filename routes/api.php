<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SV Saúde Virtual - Rotas da API (TCC)
|--------------------------------------------------------------------------
|
| Aqui são definidas as rotas da API para o sistema SV Saúde Virtual.
| Estas rotas retornam dados mockados (simulados) em formato JSON,
| facilitando o desenvolvimento front-end e a apresentação do TCC
| sem a necessidade de dependências complexas de banco de dados neste estágio.
|
*/

/**
 * 1. Rota de Status da API
 * Endpoint: GET /api/status
 * Objetivo: Verificar a saúde da API, conformidade com LGPD e normas do SUS.
 */
Route::get('/status', function () {
    return response()->json([
        'status' => 'online',
        'sistema' => 'SV Saúde Virtual',
        'versao' => '1.0.0',
        'ambiente' => 'desenvolvimento',
        'conformidade_sus' => [
            'status' => 'Conforme',
            'parametrizado_cnes' => true,
        ],
        'conformidade_lgpd' => [
            'status' => 'Ativo',
            'dados_pessoais_criptografados' => true,
            'politica_privacidade' => 'v1.2-2026',
        ]
    ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
});

/**
 * 2. Rota de Unidades Básicas de Saúde (UBS / Postos de Saúde)
 * Endpoint: GET /api/unidades
 * Objetivo: Listar os postos de saúde e unidades de atendimento geridos pelo sistema.
 */
Route::get('/unidades', function () {
    return response()->json([
        [
            'id' => 1,
            'nome' => 'UBS Central Dona Francisca',
            'cnes' => '1234567', // Cadastro Nacional de Estabelecimentos de Saúde (Padrão SUS)
            'endereco' => 'Rua das Flores, 120 - Centro',
            'telefone' => '(11) 3222-1000',
            'tipo' => 'Unidade Básica de Saúde',
            'status_funcionamento' => 'Aberto',
        ],
        [
            'id' => 2,
            'nome' => 'Posto de Saúde da Família Vila Nova',
            'cnes' => '7654321', // Cadastro Nacional de Estabelecimentos de Saúde (Padrão SUS)
            'endereco' => 'Avenida Brasil, 450 - Vila Nova',
            'telefone' => '(11) 3222-2000',
            'tipo' => 'Posto de Saúde da Família',
            'status_funcionamento' => 'Aberto',
        ]
    ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
});

/**
 * 3. Rota de Profissionais de Saúde
 * Endpoint: GET /api/profissionais
 * Objetivo: Listar o corpo médico, de enfermagem e administrativo das unidades.
 */
Route::get('/profissionais', function () {
    return response()->json([
        [
            'id' => 1,
            'nome' => 'Dr. Fernando Souza',
            'registro_profissional' => 'CRM/SP 123456',
            'funcao' => 'Médico Clínico Geral',
            'unidade_vinculo_id' => 1, // UBS Central
            'disponibilidade' => 'Segunda a Sexta, das 08:00 às 17:00',
            'status' => 'Ativo'
        ],
        [
            'id' => 2,
            'nome' => 'Dra. Mariana Costa',
            'registro_profissional' => 'CRM/SP 654321',
            'funcao' => 'Pediatra',
            'unidade_vinculo_id' => 2, // Posto Vila Nova
            'disponibilidade' => 'Terças e Quintas, das 09:00 às 16:00',
            'status' => 'Ativo'
        ]
    ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
});

/**
 * 4. Rota de Agendamentos Online
 * Endpoint: GET /api/agendamentos
 * Objetivo: Listar consultas agendadas pelos pacientes. 
 * Nota de LGPD: Os dados sensíveis dos pacientes estão anonimizados ou representados por chaves temporárias para privacidade.
 */
Route::get('/agendamentos', function () {
    return response()->json([
        [
            'id' => 1,
            'paciente_id_anonimizado' => 'pac_sha256_8f9e0a1b', // LGPD: Identificador hash para proteger dados do paciente
            'unidade_id' => 1,
            'profissional_id' => 1,
            'data_hora' => '2026-06-16 09:00:00',
            'modalidade' => 'Presencial',
            'status' => 'Confirmado',
            'observacoes' => 'Paciente deve trazer documento com foto e cartão do SUS.'
        ],
        [
            'id' => 2,
            'paciente_id_anonimizado' => 'pac_sha256_3c4d5e6f', // LGPD: Identificador hash para proteger dados do paciente
            'unidade_id' => 2,
            'profissional_id' => 2,
            'data_hora' => '2026-06-17 14:30:00',
            'modalidade' => 'Teleconsulta',
            'status' => 'Pendente',
            'observacoes' => 'Link da teleconsulta será enviado 15 minutos antes por SMS.'
        ]
    ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
});
