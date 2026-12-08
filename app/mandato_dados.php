<?php
/**
 * Carga inicial do "Mandato em números", tirada do SAPL da Câmara Municipal de Nova Friburgo
 * (sapl.novafriburgo.rj.leg.br/parlamentar/136/materias, matérias com Maicon Gonçalves como primeiro autor), consultado em 08/12/2026.
 * Entra uma vez (mp_config 'seed_v'). Depois disso, tudo é editado no Painel › Mandato.
 */
defined('APP') or exit;

const MP_SAPL = 'https://sapl.novafriburgo.rj.leg.br';

// Totais 2025-2026 como primeiro autor (SAPL)
const MP_NUMEROS_SEED = [
    'projetos' => '15', 'leis' => '4', 'requerimentos' => '29', 'indicacoes' => '3', 'audiencias' => '4', 'mocoes' => '21',
    'numeros_ate' => '2026-12-08',
    'numeros_fonte' => 'SAPL da Câmara Municipal de Nova Friburgo (matérias em que o vereador é o primeiro autor, 2025 e 2026)',
];

/* Projetos de lei: [slug, numero, titulo, resumo, o que muda (linhas), tema, fase, data da fase, apresentado em, id no SAPL, pdf, consulta aberta, destaque] */
const MP_PROJETOS_SEED = [
    ['remicao-do-foro', '313/2026', 'Remição do foro com regras claras e parcelamento',
        'Facilita para o morador deixar de pagar o foro para sempre e ter a propriedade plena do imóvel, com critérios claros de cálculo. O dinheiro arrecadado ajuda a cobrir o déficit da previdência dos servidores municipais.',
        "Critérios claros para calcular a remição do foro\nCaminho mais simples para o morador ter a propriedade plena\nReceita usada para reduzir o déficit da previdência municipal\nSimule quanto custaria no Simulador de Remição de Foro deste site",
        'Moradia', 'protocolado', '2026-12-04', '2026-12-03', 48841, '2026/48841/plo_foro.pdf', 1, 1],
    ['publicidade-de-bets', '252/2026', 'Proibição de propaganda de bets em espaços públicos',
        'Proíbe propaganda de casas de apostas on-line (bets) em prédios e espaços da Prefeitura e em eventos promovidos, apoiados ou autorizados pelo município.',
        "Sem anúncio de bets em prédios e espaços públicos municipais\nSem propaganda de apostas em eventos feitos ou apoiados pela Prefeitura",
        'Saúde e família', 'comissoes', '2026-08-18', '2026-07-13', 48555, '2026/48555/projeto_de_lei_bets_-assinado.pdf', 1, 1],
    ['escuta-especializada-criancas', '159/2026', 'Escuta especializada de crianças vítimas de violência',
        'Cria um fluxo de atendimento para que crianças e adolescentes vítimas ou testemunhas de violência não precisem repetir o que viveram para várias pessoas. Virou a Lei Municipal nº 5.172.',
        "Escuta feita por profissionais preparados, em ambiente reservado\nDepoimento especial gravado, sem contato com o suposto agressor\nFluxo integrado entre as secretarias e a rede de proteção\nCapacitação de servidores da Educação e da Assistência Social",
        'Crianças e adolescentes', 'lei', '2026-10-15', '2026-03-10', 48248, '2026/48248/projeto_de_lei_-_escuta_especializada.pdf', 0, 1],
    ['transporte-por-aplicativo', '111/2025', 'Regulamentação do transporte por aplicativo',
        'Cria regras municipais para o transporte de passageiros por aplicativo, seguindo a lei federal, com mais segurança para motoristas e passageiros. Aprovado pela Câmara e enviado à Prefeitura.',
        "Selo de identificação municipal para os carros cadastrados\nFiscalização contra o transporte clandestino\nCarros com até 13 anos, com inspeção periódica\nCapacitação e incentivos para os motoristas",
        'Mobilidade', 'aprovado', '2026-03-13', '2025-09-30', 47964, '2025/47964/projeto_de_lei_municipal.pdf', 0, 0],
    ['transparencia-em-eventos-publicos', '50/2025', 'Placas de transparência em eventos com dinheiro público',
        'Obriga os eventos públicos feitos com dinheiro público a ter placas ou painéis informativos para a população. Virou a Lei Municipal nº 5.101.',
        "Placas ou painéis informativos nos eventos feitos com dinheiro público\nMais transparência para quem participa do evento",
        'Transparência', 'lei', '2025-10-29', '2025-05-22', 47708, '2025/47708/projeto_eventos_publicos_-_texto_final-_assinado.pdf', 0, 0],
    ['transparencia-em-eventos-publicos-ampliacao', '130/2025', 'Mais regras na lei de transparência em eventos públicos',
        'Amplia a Lei 5.101/2025, que exige informação sobre o gasto em eventos públicos, com novos parágrafos e ajustes. Virou a Lei Municipal nº 5.162.',
        "Regras mais detalhadas para a informação dos gastos em eventos\nAjustes nos artigos 2º e 8º da Lei 5.101",
        'Transparência', 'lei', '2026-09-15', '2025-11-24', 48076, '2025/48076/emenda_aditiva_lei_5101.pdf', 0, 0],
    ['nome-de-rua-paulo-alves-de-paula', '209/2026', 'Nome de rua no Jardim Califórnia: Paulo Alves de Paula',
        'Dá o nome de Paulo Alves de Paula a uma rua do bairro Jardim Califórnia. Virou a Lei Municipal nº 5.180.',
        "Rua do Jardim Califórnia passa a se chamar Paulo Alves de Paula",
        'Homenagem', 'lei', '2026-10-26', '2026-05-18', 48419, '2026/48419/pl_assinada.pdf', 0, 0],
    ['lista-de-profissionais-nos-postos-de-saude', '55/2025', 'Lista dos profissionais de saúde em cada posto',
        'Obriga a Secretaria de Saúde a publicar na internet e em cada Unidade Básica de Saúde o nome, a função, o horário e o plantão dos profissionais. Aprovado pela Câmara e enviado à Prefeitura.',
        "Quadro com os profissionais de cada posto, com horário e plantão\nA mesma lista publicada na internet\nPaciente sabe quem está de plantão antes de sair de casa",
        'Saúde', 'aprovado', '2025-10-31', '2025-06-04', 47735, '2025/47735/lei_listagem_saude_assinado..pdf', 0, 0],
    ['arvores-em-casas-de-familias-vulneraveis', '211/2026', 'Árvores com risco em casas de famílias de baixa renda',
        'Prevê medidas para reduzir o risco de árvores em imóveis onde moram famílias em situação de vulnerabilidade social, que não têm como pagar uma poda ou retirada.',
        "Apoio a famílias de baixa renda com árvore de risco no terreno\nMais segurança para essas famílias",
        'Meio ambiente', 'comissoes', '2026-06-25', '2026-05-20', 48424, '2026/48424/projeto.pdf', 1, 0],
    ['fiscalizacao-ambiental-colaborativa', '210/2026', 'Fiscalização ambiental colaborativa',
        'Cria diretrizes para que a população ajude a fiscalizar o meio ambiente em Nova Friburgo, junto com o poder público. O texto foi retirado da pauta a pedido do autor para ajustes.',
        "Diretrizes para a população colaborar com a fiscalização ambiental",
        'Meio ambiente', 'votacao', '2026-11-16', '2026-05-20', 48423, '2026/48423/plo_fiscalizacao_ambiental_-_assinadoo.pdf', 1, 0],
    ['jornada-reduzida-servidores-com-deficiencia', '145/2026', 'Jornada reduzida para servidores com deficiência ou responsáveis',
        'Altera a Lei 5.126/2025 para tratar da jornada reduzida de servidores públicos com deficiência ou que são responsáveis legais por pessoa com deficiência.',
        "Regras mais claras para a jornada reduzida desses servidores",
        'Inclusão', 'comissoes', '2026-03-10', '2026-02-03', 48158, '2026/48158/emenda_aditiva_lei_5.126.pdf', 0, 0],
    ['incentivo-agentes-de-saude-e-endemias', '132/2025', 'Incentivo financeiro para agentes de saúde e de endemias',
        'Autoriza e regulamenta o Incentivo Financeiro Adicional (IFA) para os agentes comunitários de saúde e os agentes de combate às endemias.',
        "Regras para o pagamento do incentivo adicional aos agentes",
        'Saúde', 'votacao', null, '2025-11-27', 48087, '2025/48087/projeto.pdf', 0, 0],
    ['jovem-aprendiz-em-contratos-da-prefeitura', '143/2025', 'Prioridade para jovens vulneráveis no Jovem Aprendiz',
        'Dá prioridade a jovens em situação de vulnerabilidade nas vagas de Jovem Aprendiz das empresas contratadas pela Prefeitura.',
        "Vagas de Jovem Aprendiz nos contratos da Prefeitura com prioridade para jovens vulneráveis",
        'Juventude', 'votacao', null, '2025-12-17', 48141, '2025/48141/projeto_jovem_aprendiz.pdf', 0, 0],
    ['educacao-fisica-nas-escolas', '12/2025', 'Educação física em todas as etapas da escola',
        'Alterava a Lei 4.644/2018, sobre a educação física na educação infantil e nos ensinos fundamental e médio.',
        "Mudanças na lei municipal de educação física escolar",
        'Educação', 'arquivado', '2025-08-13', '2025-02-04', 47468, '2025/47468/altera_lei_4644_educacao_fisica_assinado.pdf', 0, 0],
];

/* Requerimentos de informação à Prefeitura: [numero, apresentado em, assunto, fase (enviado|respondido|concluido), id no SAPL] */
const MP_REQUERIMENTOS_SEED = [
    ['158/2026', '2026-10-22', 'Contrato, equipe, custos e fiscalização da nefrologia e da hemodiálise do Hospital Raul Sertã', 'concluido', 48725],
    ['157/2026', '2026-10-22', 'Gestão, regulação e fiscalização da concessão de água e esgoto', 'concluido', 48724],
    ['156/2026', '2026-10-15', 'Bancas de jornal nas ruas: autorizações, funcionamento e fiscalização', 'enviado', 48715],
    ['155/2026', '2026-10-15', 'Cobrança da dívida ativa e ações de execução fiscal', 'enviado', 48714],
    ['154/2026', '2026-10-15', 'Política municipal para a população em situação de rua', 'enviado', 48713],
    ['152/2026', '2026-10-13', 'Organização e distribuição dos profissionais da rede municipal de ensino', 'respondido', 48706],
    ['151/2026', '2026-10-13', 'Concessão da iluminação pública (PPP)', 'concluido', 48705],
    ['150/2026', '2026-09-29', 'Servidores que acumulam o cargo público com trabalho particular', 'concluido', 48686],
    ['149/2026', '2026-09-22', 'Gastos completos do "Um Encanto de Natal" 2025 e providências após a análise do TCE-RJ', 'concluido', 48681],
    ['147/2026', '2026-09-21', 'Comércio ambulante em pontos fixos e em eventos', 'concluido', 48678],
    ['146/2026', '2026-09-17', 'Servidores concursados em estágio probatório', 'concluido', 48675],
    ['145/2026', '2026-09-16', 'Filas de espera para consultas, exames e cirurgias', 'enviado', 48674],
    ['140/2026', '2026-09-09', 'Auxílio de transporte intermunicipal dos servidores do Raul Sertã e da Maternidade', 'enviado', 48655],
    ['139/2026', '2026-09-04', 'Uso de bicicletas e patinetes elétricos nas ruas', 'enviado', 48649],
    ['137/2026', '2026-08-25', 'Imóveis sob foro (aforamento) no município', 'enviado', 48629],
    ['136/2026', '2026-08-25', 'Contrato 180/2025 da limpeza urbana (EBMA)', 'enviado', 48628],
    ['104/2026', '2026-05-20', 'Programas de artes marciais e lutas para crianças e adolescentes', 'concluido', 48421],
    ['97/2026', '2026-04-27', 'Impactos da obra da ponte em Conselheiro Paulino no trânsito e no bairro', 'concluido', 48368],
    ['91/2026', '2026-04-08', 'Informações complementares sobre o contrato 180/2025 da limpeza urbana (EBMA)', 'concluido', 48330],
    ['73/2026', '2026-02-26', 'Projeto de habitação de interesse social (programa HIS/FAR)', 'concluido', 48212],
    ['72/2026', '2026-02-11', 'Contrato de concessão 180/2025 da limpeza urbana (EBMA/Vital)', 'concluido', 48181],
    ['49/2025', '2025-10-31', 'Fundo Municipal de Previdência dos servidores', 'concluido', 48016],
    ['42/2025', '2025-09-16', 'Serviço de táxi no município', 'concluido', 47937],
    ['37/2025', '2025-08-08', 'Equipe, planejamento e uso do dinheiro das multas de trânsito', 'concluido', 47848],
    ['36/2025', '2025-08-05', 'Lista atualizada de precatórios e RPVs que a Prefeitura deve', 'concluido', 47830],
    ['14/2025', '2025-04-25', 'Secretaria de Esportes e Lazer', 'concluido', 47661],
    ['6/2025', '2025-02-05', 'Pontes na região de Lumiar e São Pedro da Serra', 'concluido', 47476],
    ['5/2025', '2025-02-05', 'Empréstimos (operações de crédito) autorizados e contratados pela Prefeitura', 'concluido', 47475],
    ['3/2025', '2025-02-04', 'Profissionais de educação física da rede municipal', 'concluido', 47467],
];
