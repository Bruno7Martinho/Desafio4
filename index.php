<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de Lógica com PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
        }
        
        h1, h2 {
            color: #333;
        }
        
        .exercicio {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 20px 0;
            background: #f9f9f9;
        }
        
        .form-group {
            margin: 10px 0;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input, select {
            padding: 8px;
            width: 200px;
            border: 1px solid #ccc;
        }
        
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }
        
        button:hover {
            background: #0056b3;
        }
        
        .result {
            margin-top: 10px;
            padding: 10px;
            border-radius: 4px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
    </style>
</head>
<body>
    <h1>Desafio 4 Bruno Martinho</h1>
    <h3>Professor: Jefferson Leon</h3>
    
    <?php
    function validarNumero($valor, $min = null, $max = null) {
        if (!isset($valor) || $valor === '') {
            return false;
        }
        
        $valor = str_replace(',', '.', trim($valor));
        $numero = filter_var($valor, FILTER_VALIDATE_FLOAT);
        
        if ($numero === false) {
            return false;
        }
        
        if ($min !== null && $numero < $min) {
            return false;
        }
        
        if ($max !== null && $numero > $max) {
            return false;
        }
        
        return $numero;
    }
    
    function validarInteiro($valor, $min = null, $max = null) {
        if (!isset($valor) || $valor === '') {
            return false;
        }
        
        $numero = filter_var($valor, FILTER_VALIDATE_INT);
        
        if ($numero === false) {
            return false;
        }
        
        if ($min !== null && $numero < $min) {
            return false;
        }
        
        if ($max !== null && $numero > $max) {
            return false;
        }
        
        return $numero;
    }
    
    function formatarNumero($numero, $decimais = 2) {
        return number_format($numero, $decimais, ',', '.');
    }
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'conversor_moedas') {
            $reais = validarNumero($_POST['reais'] ?? '', 0);
            $cotacao = validarNumero($_POST['cotacao'] ?? '', 0);
            
            if ($reais !== false && $cotacao !== false) {
                $dolares = $reais / $cotacao;
                $resultado1 = "R$ " . formatarNumero($reais) . " equivalem a US$ " . formatarNumero($dolares);
                $classeResultado1 = "success";
            } else {
                $resultado1 = "Por favor, insira valores válidos para Reais e Cotação.";
                $classeResultado1 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'area_perimetro') {
            $base = validarNumero($_POST['base'] ?? '', 0);
            $altura = validarNumero($_POST['altura'] ?? '', 0);
            
            if ($base !== false && $altura !== false) {
                $area = $base * $altura;
                $perimetro = 2 * ($base + $altura);
                $resultado2 = "Área: " . formatarNumero($area) . " m²<br>Perímetro: " . formatarNumero($perimetro) . " m";
                $classeResultado2 = "success";
            } else {
                $resultado2 = "Por favor, insira valores válidos para Base e Altura.";
                $classeResultado2 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'consumo_combustivel') {
            $distancia = validarNumero($_POST['distancia'] ?? '', 0);
            $combustivel = validarNumero($_POST['combustivel'] ?? '', 0);
            
            if ($distancia !== false && $combustivel !== false && $combustivel > 0) {
                $consumo = $distancia / $combustivel;
                $resultado3 = "Consumo médio: " . formatarNumero($consumo) . " Km/L";
                $classeResultado3 = "success";
            } else {
                $resultado3 = "Por favor, insira valores válidos para Distância e Combustível.";
                $classeResultado3 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'situacao_aluno') {
            $n1 = validarNumero($_POST['n1'] ?? '', 0, 10);
            $n2 = validarNumero($_POST['n2'] ?? '', 0, 10);
            
            if ($n1 !== false && $n2 !== false) {
                $media = ($n1 + $n2) / 2;
                
                if ($media >= 7) {
                    $situacao = "Aprovado";
                } elseif ($media >= 4) {
                    $situacao = "Em Recuperação";
                } else {
                    $situacao = "Reprovado";
                }
                
                $resultado4 = "Média: " . formatarNumero($media) . "<br>Situação: " . $situacao;
                $classeResultado4 = "success";
            } else {
                $resultado4 = "Por favor, insira notas válidas entre 0 e 10.";
                $classeResultado4 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'verificador_idade') {
            $ano_nascimento = validarInteiro($_POST['ano_nascimento'] ?? '', 1900, date('Y'));
            
            if ($ano_nascimento !== false) {
                $idade = date('Y') - $ano_nascimento;
                
                if ($idade >= 18 && $idade < 70) {
                    $voto = "Voto Obrigatório";
                } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                    $voto = "Voto Facultativo";
                } else {
                    $voto = "Não pode votar";
                }
                
                $resultado5 = "Idade: " . $idade . " anos<br>" . $voto;
                $classeResultado5 = "success";
            } else {
                $resultado5 = "Por favor, insira um ano de nascimento válido.";
                $classeResultado5 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'par_impar') {
            $numero = validarInteiro($_POST['numero'] ?? '');
            
            if ($numero !== false) {
                if ($numero % 2 == 0) {
                    $resultado6 = "O número " . $numero . " é PAR";
                } else {
                    $resultado6 = "O número " . $numero . " é ÍMPAR";
                }
                $classeResultado6 = "success";
            } else {
                $resultado6 = "Por favor, insira um número inteiro válido.";
                $classeResultado6 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'dia_semana') {
            $numero_dia = validarInteiro($_POST['numero_dia'] ?? '', 1, 7);
            
            if ($numero_dia !== false) {
                switch ($numero_dia) {
                    case 1: $dia = "Domingo"; break;
                    case 2: $dia = "Segunda-feira"; break;
                    case 3: $dia = "Terça-feira"; break;
                    case 4: $dia = "Quarta-feira"; break;
                    case 5: $dia = "Quinta-feira"; break;
                    case 6: $dia = "Sexta-feira"; break;
                    case 7: $dia = "Sábado"; break;
                    default: $dia = "Número inválido";
                }
                
                $resultado7 = $numero_dia . " - " . $dia;
                $classeResultado7 = "success";
            } else {
                $resultado7 = "Por favor, insira um número entre 1 e 7.";
                $classeResultado7 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'operacoes_matematicas') {
            $n1 = validarNumero($_POST['n1_calc'] ?? '');
            $n2 = validarNumero($_POST['n2_calc'] ?? '');
            $operacao = $_POST['operacao'] ?? '';
            
            if ($n1 !== false && $n2 !== false && $operacao !== '') {
                switch ($operacao) {
                    case 'somar':
                        $resultado = $n1 + $n2;
                        $simbolo = '+';
                        break;
                    case 'subtrair':
                        $resultado = $n1 - $n2;
                        $simbolo = '-';
                        break;
                    case 'multiplicar':
                        $resultado = $n1 * $n2;
                        $simbolo = '×';
                        break;
                    case 'dividir':
                        if ($n2 != 0) {
                            $resultado = $n1 / $n2;
                            $simbolo = '÷';
                        } else {
                            $resultado8 = "Erro: Divisão por zero não é permitida.";
                            $classeResultado8 = "error";
                            break;
                        }
                        break;
                    default:
                        $resultado8 = "Operação inválida.";
                        $classeResultado8 = "error";
                        break;
                }
                
                if (!isset($resultado8)) {
                    $resultado8 = $n1 . " " . $simbolo . " " . $n2 . " = " . formatarNumero($resultado);
                    $classeResultado8 = "success";
                }
            } else {
                $resultado8 = "Por favor, preencha todos os campos corretamente.";
                $classeResultado8 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'mes_extenso') {
            $numero_mes = validarInteiro($_POST['numero_mes'] ?? '', 1, 12);
            
            if ($numero_mes !== false) {
                switch ($numero_mes) {
                    case 1: $mes = "Janeiro"; break;
                    case 2: $mes = "Fevereiro"; break;
                    case 3: $mes = "Março"; break;
                    case 4: $mes = "Abril"; break;
                    case 5: $mes = "Maio"; break;
                    case 6: $mes = "Junho"; break;
                    case 7: $mes = "Julho"; break;
                    case 8: $mes = "Agosto"; break;
                    case 9: $mes = "Setembro"; break;
                    case 10: $mes = "Outubro"; break;
                    case 11: $mes = "Novembro"; break;
                    case 12: $mes = "Dezembro"; break;
                    default: $mes = "Número inválido";
                }
                
                $resultado9 = $numero_mes . " - " . $mes;
                $classeResultado9 = "success";
            } else {
                $resultado9 = "Por favor, insira um número entre 1 e 12.";
                $classeResultado9 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'fatorial') {
            $numero = validarInteiro($_POST['numero_fatorial'] ?? '', 0);
            
            if ($numero !== false) {
                if ($numero == 0) {
                    $fatorial = 1;
                } else {
                    $fatorial = 1;
                    for ($i = 1; $i <= $numero; $i++) {
                        $fatorial *= $i;
                    }
                }
                
                $resultado10 = "O fatorial de " . $numero . " é " . $fatorial;
                $classeResultado10 = "success";
            } else {
                $resultado10 = "Por favor, insira um número inteiro não negativo.";
                $classeResultado10 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'soma_ate_n') {
            $n = validarInteiro($_POST['n_soma'] ?? '', 1);
            
            if ($n !== false) {
                $soma = 0;
                for ($i = 1; $i <= $n; $i++) {
                    $soma += $i;
                }
                
                $resultado11 = "A soma dos números de 1 a " . $n . " é " . $soma;
                $classeResultado11 = "success";
            } else {
                $resultado11 = "Por favor, insira um número inteiro positivo.";
                $classeResultado11 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'sequencia_pares') {
            $inicio = validarInteiro($_POST['inicio'] ?? '');
            $fim = validarInteiro($_POST['fim'] ?? '');
            
            if ($inicio !== false && $fim !== false && $fim > $inicio) {
                $pares = [];
                for ($i = $inicio; $i <= $fim; $i++) {
                    if ($i % 2 == 0) {
                        $pares[] = $i;
                    }
                }
                
                if (count($pares) > 0) {
                    $resultado12 = "Pares entre " . $inicio . " e " . $fim . ": " . implode(", ", $pares);
                } else {
                    $resultado12 = "Não há números pares entre " . $inicio . " e " . $fim;
                }
                $classeResultado12 = "success";
            } else {
                $resultado12 = "Por favor, insira números inteiros válidos, sendo o final maior que o inicial.";
                $classeResultado12 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'media_varios') {
            $notas = $_POST['notas'] ?? [];
            $notas_validas = [];
            $erros = [];
            
            foreach ($notas as $index => $nota) {
                $nota_validada = validarNumero($nota, 0, 10);
                if ($nota_validada !== false) {
                    $notas_validas[] = $nota_validada;
                } else {
                    $erros[] = "Nota " . ($index + 1) . " é inválida.";
                }
            }
            
            if (count($erros) == 0 && count($notas_validas) > 0) {
                $media = array_sum($notas_validas) / count($notas_validas);
                $resultado13 = "Média das " . count($notas_validas) . " notas: " . formatarNumero($media);
                $classeResultado13 = "success";
            } else {
                $resultado13 = "Por favor, insira todas as notas válidas (0 a 10).<br>" . implode("<br>", $erros);
                $classeResultado13 = "error";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'lista_compras') {
            $itens_selecionados = $_POST['itens'] ?? [];
            
            if (count($itens_selecionados) > 0) {
                $resultado14 = "Itens selecionados:<br>";
                foreach ($itens_selecionados as $item) {
                    $resultado14 .= "- " . htmlspecialchars($item) . "<br>";
                }
                $classeResultado14 = "success";
            } else {
                $resultado14 = "Nenhum item selecionado.";
                $classeResultado14 = "info";
            }
        }
        
        if (isset($_POST['exercicio']) && $_POST['exercicio'] == 'maior_valor') {
            $numeros = $_POST['numeros'] ?? [];
            $numeros_validos = [];
            $erros = [];
            
            foreach ($numeros as $index => $numero) {
                $numero_validado = validarNumero($numero);
                if ($numero_validado !== false) {
                    $numeros_validos[] = $numero_validado;
                } else {
                    $erros[] = "Número " . ($index + 1) . " é inválido.";
                }
            }
            
            if (count($erros) == 0 && count($numeros_validos) > 0) {
                $maior = max($numeros_validos);
                $resultado15 = "O maior número digitado foi: " . $maior;
                $classeResultado15 = "success";
            } else {
                $resultado15 = "Por favor, insira todos os números válidos.<br>" . implode("<br>", $erros);
                $classeResultado15 = "error";
            }
        }
    }
    ?>

    

    <div class="exercicio">
        <h3>1. Conversor de Moedas</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="conversor_moedas">
            <div class="form-group">
                <label for="reais">Valor em Reais (R$):</label>
                <input type="text" id="reais" name="reais" placeholder="Ex: 100,00" required>
            </div>
            <div class="form-group">
                <label for="cotacao">Cotação do Dólar:</label>
                <input type="text" id="cotacao" name="cotacao" placeholder="Ex: 5,10" required>
            </div>
            <button type="submit">Converter</button>
        </form>
        <?php if (isset($resultado1)): ?>
            <div class="result <?php echo $classeResultado1; ?>"><?php echo $resultado1; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>2. Calculadora de Área e Perímetro</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="area_perimetro">
            <div class="form-group">
                <label for="base">Base (m):</label>
                <input type="text" id="base" name="base" placeholder="Ex: 5,0" required>
            </div>
            <div class="form-group">
                <label for="altura">Altura (m):</label>
                <input type="text" id="altura" name="altura" placeholder="Ex: 3,0" required>
            </div>
            <button type="submit">Calcular</button>
        </form>
        <?php if (isset($resultado2)): ?>
            <div class="result <?php echo $classeResultado2; ?>"><?php echo $resultado2; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>3. Consumo de Combustível</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="consumo_combustivel">
            <div class="form-group">
                <label for="distancia">Distância (Km):</label>
                <input type="text" id="distancia" name="distancia" placeholder="Ex: 350" required>
            </div>
            <div class="form-group">
                <label for="combustivel">Combustível (L):</label>
                <input type="text" id="combustivel" name="combustivel" placeholder="Ex: 40" required>
            </div>
            <button type="submit">Calcular</button>
        </form>
        <?php if (isset($resultado3)): ?>
            <div class="result <?php echo $classeResultado3; ?>"><?php echo $resultado3; ?></div>
        <?php endif; ?>
    </div>

   

    <div class="exercicio">
        <h3>4. Situação do Aluno</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="situacao_aluno">
            <div class="form-group">
                <label for="n1">Nota 1:</label>
                <input type="text" id="n1" name="n1" placeholder="0 a 10" required>
            </div>
            <div class="form-group">
                <label for="n2">Nota 2:</label>
                <input type="text" id="n2" name="n2" placeholder="0 a 10" required>
            </div>
            <button type="submit">Verificar Situação</button>
        </form>
        <?php if (isset($resultado4)): ?>
            <div class="result <?php echo $classeResultado4; ?>"><?php echo $resultado4; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>5. Verificador de Idade</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="verificador_idade">
            <div class="form-group">
                <label for="ano_nascimento">Ano de Nascimento:</label>
                <input type="number" id="ano_nascimento" name="ano_nascimento" min="1900" max="<?php echo date('Y'); ?>" placeholder="Ex: 1990" required>
            </div>
            <button type="submit">Verificar</button>
        </form>
        <?php if (isset($resultado5)): ?>
            <div class="result <?php echo $classeResultado5; ?>"><?php echo $resultado5; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>6. Par ou Ímpar</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="par_impar">
            <div class="form-group">
                <label for="numero">Número Inteiro:</label>
                <input type="number" id="numero" name="numero" placeholder="Ex: 15" required>
            </div>
            <button type="submit">Verificar</button>
        </form>
        <?php if (isset($resultado6)): ?>
            <div class="result <?php echo $classeResultado6; ?>"><?php echo $resultado6; ?></div>
        <?php endif; ?>
    </div>

    
    <div class="exercicio">
        <h3>7. Dia da Semana</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="dia_semana">
            <div class="form-group">
                <label for="numero_dia">Número (1-7):</label>
                <select id="numero_dia" name="numero_dia" required>
                    <option value="">Selecione o dia...</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                </select>
            </div>
            <button type="submit">Exibir Dia</button>
        </form>
        <?php if (isset($resultado7)): ?>
            <div class="result <?php echo $classeResultado7; ?>"><?php echo $resultado7; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>8. Operações Matemáticas</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="operacoes_matematicas">
            <div class="form-group">
                <label for="n1_calc">Número 1:</label>
                <input type="text" id="n1_calc" name="n1_calc" placeholder="Ex: 10" required>
            </div>
            <div class="form-group">
                <label for="n2_calc">Número 2:</label>
                <input type="text" id="n2_calc" name="n2_calc" placeholder="Ex: 5" required>
            </div>
            <div class="form-group">
                <label for="operacao">Operação:</label>
                <select id="operacao" name="operacao" required>
                    <option value="">Selecione...</option>
                    <option value="somar">Somar</option>
                    <option value="subtrair">Subtrair</option>
                    <option value="multiplicar">Multiplicar</option>
                    <option value="dividir">Dividir</option>
                </select>
            </div>
            <button type="submit">Calcular</button>
        </form>
        <?php if (isset($resultado8)): ?>
            <div class="result <?php echo $classeResultado8; ?>"><?php echo $resultado8; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>9. Mês por Extenso</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="mes_extenso">
            <div class="form-group">
                <label for="numero_mes">Número do Mês (1-12):</label>
                <select id="numero_mes" name="numero_mes" required>
                    <option value="">Selecione...</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                </select>
            </div>
            <button type="submit">Obter Mês</button>
        </form>
        <?php if (isset($resultado9)): ?>
            <div class="result <?php echo $classeResultado9; ?>"><?php echo $resultado9; ?></div>
        <?php endif; ?>
    </div>

    

    <div class="exercicio">
        <h3>10. Fatorial de um Número</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="fatorial">
            <div class="form-group">
                <label for="numero_fatorial">Número:</label>
                <input type="number" id="numero_fatorial" name="numero_fatorial" min="0" placeholder="Ex: 5" required>
            </div>
            <button type="submit">Calcular Fatorial</button>
        </form>
        <?php if (isset($resultado10)): ?>
            <div class="result <?php echo $classeResultado10; ?>"><?php echo $resultado10; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>11. Somatório de 1 a N</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="soma_ate_n">
            <div class="form-group">
                <label for="n_soma">Número N:</label>
                <input type="number" id="n_soma" name="n_soma" min="1" placeholder="Ex: 10" required>
            </div>
            <button type="submit">Calcular Soma</button>
        </form>
        <?php if (isset($resultado11)): ?>
            <div class="result <?php echo $classeResultado11; ?>"><?php echo $resultado11; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>12. Sequência de Pares (Intervalo)</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="sequencia_pares">
            <div class="form-group">
                <label for="inicio">Número Inicial:</label>
                <input type="number" id="inicio" name="inicio" placeholder="Ex: 5" required>
            </div>
            <div class="form-group">
                <label for="fim">Número Final:</label>
                <input type="number" id="fim" name="fim" placeholder="Ex: 15" required>
            </div>
            <button type="submit">Encontrar Pares</button>
        </form>
        <?php if (isset($resultado12)): ?>
            <div class="result <?php echo $classeResultado12; ?>"><?php echo $resultado12; ?></div>
        <?php endif; ?>
    </div>

   

    <div class="exercicio">
        <h3>13. Média de Vários Valores</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="media_varios">
            <p>Digite 5 notas (0 a 10):</p>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="form-group">
                    <label for="nota<?php echo $i; ?>">Nota <?php echo $i; ?>:</label>
                    <input type="text" id="nota<?php echo $i; ?>" name="notas[]" placeholder="0 a 10" required>
                </div>
            <?php endfor; ?>
            <button type="submit">Calcular Média</button>
        </form>
        <?php if (isset($resultado13)): ?>
            <div class="result <?php echo $classeResultado13; ?>"><?php echo $resultado13; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>14. Lista de Compras (Checkboxes)</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="lista_compras">
            <p>Selecione os itens da lista de compras:</p>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Arroz"> Arroz</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Feijão"> Feijão</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Leite"> Leite</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Ovos"> Ovos</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Pão"> Pão</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Carne"> Carne</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Frutas"> Frutas</label>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="itens[]" value="Frutas"> Refrigerante</label>
            </div>
            <button type="submit">Gerar Lista</button>
        </form>
        <?php if (isset($resultado14)): ?>
            <div class="result <?php echo $classeResultado14; ?>"><?php echo $resultado14; ?></div>
        <?php endif; ?>
    </div>

    <div class="exercicio">
        <h3>15. Encontrar o Maior Valor</h3>
        <form method="post">
            <input type="hidden" name="exercicio" value="maior_valor">
            <p>Digite 5 números:</p>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="form-group">
                    <label for="numero<?php echo $i; ?>">Número <?php echo $i; ?>:</label>
                    <input type="text" id="numero<?php echo $i; ?>" name="numeros[]" placeholder="Ex: 15" required>
                </div>
            <?php endfor; ?>
            <button type="submit">Encontrar Maior Valor</button>
        </form>
        <?php if (isset($resultado15)): ?>
            <div class="result <?php echo $classeResultado15; ?>"><?php echo $resultado15; ?></div>
        <?php endif; ?>
    </div>

</body>
</html>