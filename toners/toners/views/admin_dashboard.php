<?php
session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
AuthController::verificarAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="../assets/css/adm.css">
         <link rel="stylesheet" href="../assets/js/adm.js">
    <title>Controle de Insumos para Impressoras</title>
   
</head>
<body>
    <header>
        <div class="user-info">
               
                <a href="../logout.php" class="btn-logout">Sair</a>
            </div>
    </header>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <img src="https://i.imgur.com/X9LPQhY.png" alt="Brasão Araruama" class="header-logo">
                <div>
                    <h1>🖨️ Controle de Insumos para Impressoras</h1>
                    <p>Sistema de gestão de toners e tintas com leitor de código de barras</p>
                </div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="openTab('retirada')">📤 Retirada</button>
            <button class="tab" onclick="openTab('cadastro')">📝 Cadastro</button>
            <button class="tab" onclick="openTab('estoque')">📦 Estoque</button>
            <button class="tab" onclick="openTab('defeitos')">⚠️ Defeitos</button>
            <button class="tab" onclick="openTab('relatorio')">📊 Relatório</button>
            <button class="tab" onclick="openTab('setores')">🏢 Setores</button>
        </div>

        <div class="content">
            <!-- Aba Retirada -->
            <div id="retirada" class="tab-content active">
                <h2>Registrar Retirada</h2>
                
                <div id="scannerAlertRetirada" class="scanner-alert" style="display: none;">
                    <span class="scanner-icon">📷</span>
                    <div>
                        <strong>Modo Scanner Ativo!</strong>
                        <p>Escaneie o código de barras do produto para selecioná-lo automaticamente.</p>
                    </div>
                </div>

                <form id="formRetirada">
                    <div class="form-group">
                        <label>
                            <button type="button" class="btn btn-scanner" onclick="ativarScannerRetirada()">
                                📷 Ativar Scanner
                            </button>
                            Código de Barras do Produto:
                        </label>
                        <div class="input-with-scanner">
                            <input type="text" id="codigoBarrasRetirada" placeholder="Escaneie ou digite o código de barras">
                            <span class="scanner-badge" id="scannerBadgeRetirada" style="display: none;">🔴 SCANNER ATIVO</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Item Selecionado:</label>
                            <select id="itemRetirada" required onchange="atualizarQuantidadeMaxima()">
                                <option value="">Selecione o item...</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Quantidade:</label>
                            <div class="quantity-control">
                                <button type="button" class="quantity-btn" onclick="diminuirQuantidade()">−</button>
                                <span class="quantity-display" id="quantidadeRetirada">1</span>
                                <button type="button" class="quantity-btn" onclick="aumentarQuantidade()">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nome do Responsável:</label>
                            <input type="text" id="nomeResponsavel" required>
                        </div>
                        <div class="form-group">
                            <label>Setor:</label>
                            <select id="setorRetirada" required>
                                <option value="">Selecione o setor...</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Data:</label>
                        <input type="date" id="dataRetirada" required readonly style="background: #f8f9fa;">
                    </div>
                    <button type="submit" class="btn btn-primary">📤 Registrar Retirada</button>
                </form>
            </div>

            <!-- Aba Cadastro -->
            <div id="cadastro" class="tab-content">
                <h2>Cadastrar Novo Item</h2>

                <div id="scannerAlertCadastro" class="scanner-alert" style="display: none;">
                    <span class="scanner-icon">📷</span>
                    <div>
                        <strong>Modo Scanner Ativo!</strong>
                        <p>Escaneie o código de barras do produto para cadastrá-lo.</p>
                    </div>
                </div>

                <form id="formCadastro">
                    <div class="form-group">
                        <label>
                            <button type="button" class="btn btn-scanner" onclick="ativarScannerCadastro()">
                                📷 Ativar Scanner
                            </button>
                            Código de Barras:
                        </label>
                        <div class="input-with-scanner">
                            <input type="text" id="codigoBarras" placeholder="Escaneie ou digite o código de barras" required>
                            <span class="scanner-badge" id="scannerBadgeCadastro" style="display: none;">🔴 SCANNER ATIVO</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipo:</label>
                            <select id="tipo" required>
                                <option value="">Selecione...</option>
                                <option value="Toner">Toner</option>
                                <option value="Tinta">Tinta</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Marca:</label>
                            <input type="text" id="marca" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Modelo:</label>
                            <input type="text" id="modelo" required>
                        </div>
                        <div class="form-group">
                            <label>Quantidade:</label>
                            <input type="number" id="quantidade" min="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Estoque Mínimo:</label>
                        <input type="number" id="estoqueMinimo" min="0" value="5" required>
                    </div>
                    <div class="form-group">
                        <label>Descrição do Produto:</label>
                        <textarea id="descricaoProduto" rows="3" placeholder="Ex: Toner original, alta capacidade, cor preta..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto do Produto:</label>
                        <input type="file" id="foto" accept="image/*">
                        <img id="previewCadastro" class="image-preview" style="display:none;">
                    </div>
                    <button type="submit" class="btn btn-primary">✅ Cadastrar Item</button>
                </form>
            </div>

            <!-- Aba Estoque -->
            <div id="estoque" class="tab-content">
                <h2>Estoque Atual</h2>
                <div id="listaEstoque" class="grid"></div>
            </div>

            <!-- Aba Defeitos -->
            <div id="defeitos" class="tab-content">
                <h2>Registrar Toner/Tinta com Defeito</h2>
                <form id="formDefeito">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tipo:</label>
                            <select id="tipoDefeito" required>
                                <option value="">Selecione...</option>
                                <option value="Toner">Toner</option>
                                <option value="Tinta">Tinta</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Marca:</label>
                            <input type="text" id="marcaDefeito" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Modelo:</label>
                            <input type="text" id="modeloDefeito" required>
                        </div>
                        <div class="form-group">
                            <label>Setor:</label>
                            <select id="setorDefeito" required>
                                <option value="">Selecione o setor...</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status:</label>
                        <select id="statusDefeito" required>
                            <option value="aguardando">⏳ Aguardando</option>
                            <option value="manutencao">🔧 Em Manutenção</option>
                            <option value="concluido">✅ Concluído</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Descrição do Defeito:</label>
                        <textarea id="descricaoDefeito" rows="4" required placeholder="Descreva o problema encontrado..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">⚠️ Registrar Defeito</button>
                </form>

                <h2 style="margin-top: 40px;">Lista de Itens com Defeito</h2>
                <div id="listaDefeitos"></div>
            </div>

            <!-- Aba Relatório -->
            <div id="relatorio" class="tab-content">
                <h2>Relatório de Retiradas</h2>
                <button onclick="exportarExcel()" class="btn btn-success">📥 Exportar para Excel</button>
                <div class="table-container">
                    <table id="tabelaRelatorio">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Código</th>
                                <th>Quantidade</th>
                                <th>Responsável</th>
                                <th>Setor</th>
                            </tr>
                        </thead>
                        <tbody id="corpoRelatorio"></tbody>
                    </table>
                </div>
            </div>

            <!-- Aba Setores -->
            <div id="setores" class="tab-content">
                <h2>Gerenciar Setores</h2>
                <form id="formSetor">
                    <div class="form-group">
                        <label>Nome do Setor:</label>
                        <input type="text" id="nomeSetor" required>
                    </div>
                    <button type="submit" class="btn btn-primary">➕ Adicionar Setor</button>
                </form>
                <div id="listaSetores" style="margin-top: 30px;"></div>
            </div>
        </div>
    </div>

   <script src="../assets/js/adm.js"></script>
</body>
</html>