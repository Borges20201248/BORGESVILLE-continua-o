<?php
require_once 'conexao.php';
require_once 'funcoes.php';
include 'header.php';

try {
    $whiskys = processarEFiltrarProdutos($pdo, 'whiskys');
    $vodkas  = processarEFiltrarProdutos($pdo, 'vodkas');
    $licores = processarEFiltrarProdutos($pdo, 'licores');
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}

function renderEstoqueBadge($prod) {
    $qtd = 0;
    if (isset($prod['quantidade_estoque'])) {
        $qtd = (int) $prod['quantidade_estoque'];
    } elseif (isset($prod['estoque'])) {
        $qtd = (int) $prod['estoque'];
    } elseif (isset($prod['quantidade'])) {
        $qtd = (int) $prod['quantidade'];
    } elseif (isset($prod['qtd'])) {
        $qtd = (int) $prod['qtd'];
    } else {
        $qtd = 10;
    }
    
    if ($qtd <= 0) {
        return '<span style="display:inline-block; margin-top:6px; padding:3px 10px; font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; border-radius:20px; background: rgba(220,53,69,0.12); color:#ff8a93; border:1px solid rgba(220,53,69,0.4);">Sem estoque</span>';
    }
    
    return '<span style="display:inline-block; margin-top:6px; padding:3px 10px; font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; border-radius:20px; background: rgba(40,167,69,0.12); color:#7dd996; border:1px solid rgba(40,167,69,0.35);">Em estoque (' . $qtd . ')</span>';
}
?>

<div class="bebidas-hero" style="position:relative; overflow:hidden; background-color:#151515; border-bottom:1px solid rgba(212,154,91,0.2); padding:50px 6% 40px; margin-top:-40px; margin-bottom:0;">
    <svg width="260" height="260" style="position:absolute; right:-40px; top:50%; transform:translateY(-50%); opacity:0.15; pointer-events:none;" aria-hidden="true">
        <circle cx="130" cy="130" r="50" fill="none" stroke="#d49a5b" stroke-width="1"/>
        <circle cx="130" cy="130" r="85" fill="none" stroke="#d49a5b" stroke-width="1"/>
        <circle cx="130" cy="130" r="120" fill="none" stroke="#d49a5b" stroke-width="0.6"/>
    </svg>

    <div style="max-width:1150px; margin:0 auto; position:relative;">
        <span style="color:#d49a5b; font-size:0.8rem; text-transform:uppercase; font-weight:700; letter-spacing:3px;">Acervo Selecionado</span>
        <h1 style="color:#fff; font-size:2.2rem; font-weight:700; margin:10px 0 10px; letter-spacing:-0.5px;">Nossa Seleção de Bebidas</h1>
        <p style="color:#ccc; font-size:0.95rem; max-width:600px; line-height:1.6; margin-bottom:26px;">Whiskys envelhecidos, vodkas de pureza incomparável e licores complexos — cada rótulo escolhido a dedo pela curadoria Borgesville.</p>

        <div style="display:flex; gap:14px; flex-wrap:wrap;">
            <a href="#cat-whisky" class="btn-secondary" style="display:flex; align-items:center; gap:8px; padding:10px 20px; font-size:0.75rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12l-1 5.5a5 5 0 0 1-2 3.2V19a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-7.3a5 5 0 0 1-2-3.2L6 3Z"/><path d="M6 3h12"/></svg>
                Whiskys
            </a>
            <a href="#cat-vodka" class="btn-secondary" style="display:flex; align-items:center; gap:8px; padding:10px 20px; font-size:0.75rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v4l3 3v9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-9l3-3V3Z"/><path d="M9 12h6"/></svg>
                Vodkas
            </a>
            <a href="#cat-licor" class="btn-secondary" style="display:flex; align-items:center; gap:8px; padding:10px 20px; font-size:0.75rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3h14l-6 8v7l3 2H8l3-2v-7L5 3Z"/></svg>
                Licores
            </a>
        </div>
    </div>
</div>

<svg class="waveform-divider" viewBox="0 0 1150 26" preserveAspectRatio="none" aria-hidden="true">
    <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1150,13"
             fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
</svg>

<div class="content">

    <div id="cat-whisky" class="secao-container" style="margin-bottom: 40px; scroll-margin-top: 90px;">
        <div class="titulo-pagina" style="display:flex; align-items:center; gap:12px; margin-bottom: 5px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="flex-shrink:0;"><path d="M6 3h12l-1 5.5a5 5 0 0 1-2 3.2V19a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-7.3a5 5 0 0 1-2-3.2L6 3Z"/><path d="M6 3h12"/></svg>
            <div>
                <h2 style="margin-bottom:2px;">Whiskys</h2>
                <p style="margin-bottom:0;">Seleção de Whiskys Importados e Nacionais</p>
            </div>
        </div>
        <div class="produtos-wrapper produtos-grid-3" style="margin-top: 20px;">
            <?php if (empty($whiskys)): ?>
                <p style="color: #ffffff; opacity: 0.7;">Nenhum whisky cadastrado no momento.</p>
            <?php else: ?>
                <?php foreach ($whiskys as $prod): ?>
                    <div class="product-card" style="display: flex; flex-direction: column; overflow: hidden;">
                        <div style="width: 100%; height: 200px; background: #111; display: flex; align-items: center; justify-content: center; overflow: hidden; border-bottom: 1px solid rgba(212,154,91,0.15);">
                            <?php if (!empty($prod['imagem'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($prod['imagem']); ?>" alt="<?php echo htmlspecialchars($prod['nome']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <?php else: ?>
                                <span style="color: #555; font-size: 0.8rem; font-style: italic;">Sem imagem</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info" style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div class="product-title" style="font-size: 1.1rem; font-weight: bold; color: #fff; margin-bottom: 8px;"><?php echo htmlspecialchars($prod['nome']); ?></div>
                                <p style="color: #aaa; font-size: 0.85rem; margin-bottom: 12px;"><?php echo htmlspecialchars($prod['descricao']); ?></p>
                            </div>
                            <div>
                                <div class="product-price" style="color: #d49a5b; font-size: 1.2rem; font-weight: bold;"><?php echo 'R$ ' . number_format($prod['preco'], 2, ',', '.'); ?></div>
                                <?php echo renderEstoqueBadge($prod); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <svg class="waveform-divider" viewBox="0 0 1150 26" preserveAspectRatio="none" aria-hidden="true" style="margin-bottom: 40px; background-color:#1e1e1e;">
        <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1150,13"
                 fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
    </svg>

    <div id="cat-vodka" class="secao-container" style="margin-bottom: 40px; scroll-margin-top: 90px;">
        <div class="titulo-pagina" style="display:flex; align-items:center; gap:12px; margin-bottom: 5px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="flex-shrink:0;"><path d="M9 3h6v4l3 3v9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-9l3-3V3Z"/><path d="M9 12h6"/></svg>
            <div>
                <h2 style="margin-bottom:2px;">Vodkas</h2>
                <p style="margin-bottom:0;">As melhores marcas de vodka para seus drinks</p>
            </div>
        </div>
        <div class="produtos-wrapper produtos-grid-3" style="margin-top: 20px;">
            <?php if (empty($vodkas)): ?>
                <p style="color: #ffffff; opacity: 0.7;">Nenhuma vodka cadastrada no momento.</p>
            <?php else: ?>
                <?php foreach ($vodkas as $prod): ?>
                    <div class="product-card" style="display: flex; flex-direction: column; overflow: hidden;">
                        <div style="width: 100%; height: 200px; background: #111; display: flex; align-items: center; justify-content: center; overflow: hidden; border-bottom: 1px solid rgba(212,154,91,0.15);">
                            <?php if (!empty($prod['imagem'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($prod['imagem']); ?>" alt="<?php echo htmlspecialchars($prod['nome']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <?php else: ?>
                                <span style="color: #555; font-size: 0.8rem; font-style: italic;">Sem imagem</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info" style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div class="product-title" style="font-size: 1.1rem; font-weight: bold; color: #fff; margin-bottom: 8px;"><?php echo htmlspecialchars($prod['nome']); ?></div>
                                <p style="color: #aaa; font-size: 0.85rem; margin-bottom: 12px;"><?php echo htmlspecialchars($prod['descricao']); ?></p>
                            </div>
                            <div>
                                <div class="product-price" style="color: #d49a5b; font-size: 1.2rem; font-weight: bold;"><?php echo 'R$ ' . number_format($prod['preco'], 2, ',', '.'); ?></div>
                                <?php echo renderEstoqueBadge($prod); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <svg class="waveform-divider" viewBox="0 0 1150 26" preserveAspectRatio="none" aria-hidden="true" style="margin-bottom: 40px; background-color:#1e1e1e;">
        <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1150,13"
                 fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
    </svg>

    <div id="cat-licor" class="secao-container" style="margin-bottom: 40px; scroll-margin-top: 90px;">
        <div class="titulo-pagina" style="display:flex; align-items:center; gap:12px; margin-bottom: 5px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="flex-shrink:0;"><path d="M5 3h14l-6 8v7l3 2H8l3-2v-7L5 3Z"/></svg>
            <div>
                <h2 style="margin-bottom:2px;">Licores</h2>
                <p style="margin-bottom:0;">Sabores refinados e licores selecionados</p>
            </div>
        </div>
        <div class="produtos-wrapper produtos-grid-3" style="margin-top: 20px;">
            <?php if (empty($licores)): ?>
                <p style="color: #ffffff; opacity: 0.7;">Nenhum licor cadastrado no momento.</p>
            <?php else: ?>
                <?php foreach ($licores as $prod): ?>
                    <div class="product-card" style="display: flex; flex-direction: column; overflow: hidden;">
                        <div style="width: 100%; height: 200px; background: #111; display: flex; align-items: center; justify-content: center; overflow: hidden; border-bottom: 1px solid rgba(212,154,91,0.15);">
                            <?php if (!empty($prod['imagem'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($prod['imagem']); ?>" alt="<?php echo htmlspecialchars($prod['nome']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <?php else: ?>
                                <span style="color: #555; font-size: 0.8rem; font-style: italic;">Sem imagem</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info" style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div class="product-title" style="font-size: 1.1rem; font-weight: bold; color: #fff; margin-bottom: 8px;"><?php echo htmlspecialchars($prod['nome']); ?></div>
                                <p style="color: #aaa; font-size: 0.85rem; margin-bottom: 12px;"><?php echo htmlspecialchars($prod['descricao']); ?></p>
                            </div>
                            <div>
                                <div class="product-price" style="color: #d49a5b; font-size: 1.2rem; font-weight: bold;"><?php echo 'R$ ' . number_format($prod['preco'], 2, ',', '.'); ?></div>
                                <?php echo renderEstoqueBadge($prod); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>