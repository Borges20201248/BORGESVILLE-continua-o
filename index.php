<?php
require_once 'conexao.php';
require_once 'funcoes.php'; 
include 'header.php';
?>
    <div class="hero-banner">
        <div class="hero-overlay"></div>
        <div class="hero-content" style="justify-content: flex-start; gap: 120px;">
            <div class="bottle-wrap" aria-hidden="true" style="order: 1;">
                <svg width="220" height="340" viewBox="0 0 190 290">
                    <rect x="20" y="30" width="150" height="220" rx="4" fill="#0f0f10" stroke="#3a2f1a" stroke-width="1"/>
                    <g opacity="0.35" stroke="#d49a5b" stroke-width="0.5">
                        <path d="M20 60 L95 30 L170 60"/>
                        <path d="M20 100 L95 70 L170 100"/>
                        <path d="M20 140 L95 110 L170 140"/>
                        <path d="M20 180 L95 150 L170 180"/>
                    </g>

                    <rect x="80" y="8" width="30" height="16" rx="2" fill="#c9a35f" stroke="#8a6a35" stroke-width="1"/>
                    <rect x="83" y="24" width="24" height="16" fill="#d4b57a" stroke="#8a6a35" stroke-width="0.75"/>

                    <path d="M83 40 L107 40 Q120 52 122 70 Q128 90 128 115 Q128 175 95 190 Q62 175 62 115 Q62 90 68 70 Q70 52 83 40 Z"
                          fill="#16213a" stroke="#d49a5b" stroke-width="1.5"/>

                    <ellipse cx="95" cy="70" rx="24" ry="6" fill="none" stroke="#d49a5b" stroke-width="1"/>

                    <g transform="translate(95 118)">
                        <path d="M0 -26 L20 -14 L20 10 Q20 24 0 30 Q-20 24 -20 10 L-20 -14 Z" fill="#1f2d4d" stroke="#d49a5b" stroke-width="1.5"/>
                        <path d="M0 -20 L15 -11 L15 8 Q15 18 0 23 Q-15 18 -15 8 L-15 -11 Z" fill="none" stroke="#d49a5b" stroke-width="0.75"/>
                        <text x="0" y="1" text-anchor="middle" fill="#d49a5b" font-size="6.5" font-weight="700" letter-spacing="0.4" font-family="Montserrat, sans-serif">BORGES</text>
                        <text x="0" y="9" text-anchor="middle" fill="#d49a5b" font-size="6.5" font-weight="700" letter-spacing="0.4" font-family="Montserrat, sans-serif">VILLE</text>
                    </g>

                    <path d="M68 148 Q95 158 122 148" fill="none" stroke="#d49a5b" stroke-width="0.6" opacity="0.5"/>

                    <circle class="drop-anim" cx="95" cy="192" r="3.5" fill="#d49a5b"/>

                    <g transform="translate(95 220)">
                        <ellipse class="ripple-anim" cx="0" cy="0" rx="15" ry="4" fill="none" stroke="#d49a5b" stroke-width="1.1"/>
                        <ellipse class="ripple-anim" cx="0" cy="0" rx="15" ry="4" fill="none" stroke="#d49a5b" stroke-width="0.9" style="animation-delay:0.2s;"/>
                    </g>
                    <ellipse cx="95" cy="220" rx="38" ry="8" fill="#0d0d0d" opacity="0.6"/>
                </svg>
            </div>

            <div class="hero-text" style="order: 2;">
                <span class="hero-tag">Borgesville Heritage</span>
                <h1 class="hero-title">Onde a Tradição<br>Encontra a Alta<br>Fidelidade</h1>
                <p class="hero-subtitle">Uma seleção cirúrgica de destilados nobres, envelhecidos e importados para quem recusa o comum.</p>

                <div class="eq-bars" aria-hidden="true">
                    <span style="animation-delay:0s;"></span>
                    <span style="animation-delay:0.15s;"></span>
                    <span style="animation-delay:0.3s;"></span>
                    <span style="animation-delay:0.45s;"></span>
                    <span style="animation-delay:0.2s;"></span>
                    <span style="animation-delay:0.35s;"></span>
                    <span style="animation-delay:0.1s;"></span>
                </div>

                <div class="hero-buttons">
                    <a href="bebidas.php" class="btn-primary">Explorar Bebidas</a>
                    <a href="sobre.php" class="btn-secondary">Sobre Nós</a>
                </div>
            </div>
        </div>
    </div>

    <svg class="waveform-divider" viewBox="0 0 1150 26" preserveAspectRatio="none" aria-hidden="true">
        <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1150,13"
                  fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
    </svg>

    <div class="content index-container">

        <div class="secao-container">
            <div style="display:flex; align-items:center; gap:36px; flex-wrap:wrap;">
                <div style="flex:1; min-width:280px;">
                    <div class="titulo-pagina">
                        <h2>A Experiência Borgesville</h2>
                        <p style="color: #ffffff; opacity: 0.9;">Curadoria rigorosa, importação exclusiva e refinamento absoluto.</p>
                    </div>
                    <div class="sobre-texto">
                        <p style="color: #ffffff; opacity: 0.95;">Mais do que uma loja, a Borgesville é um manifesto de estilo de vida. Cada garrafa catalogada em nossas páginas passa por uma inspeção meticulosa de autenticidade, proveniência e envelhecimento.</p>
                        <p style="color: #ffffff; opacity: 0.95; margin-bottom:0;">Do grão à garrafa, cada rótulo carrega uma história de tradição destilada com paciência — e o nosso foco é entregar o ápice da categoria diretamente à sua porta.</p>
                    </div>
                </div>

                <div style="flex-shrink:0;">
                    <svg width="170" height="200" viewBox="0 0 170 200" aria-hidden="true">
                        <ellipse cx="85" cy="16" rx="55" ry="14" fill="#1e1e1e" stroke="#d49a5b" stroke-width="2"/>
                        <path d="M30 16 Q22 100 40 184 Q85 200 130 184 Q148 100 140 16"
                              fill="#171311" stroke="#d49a5b" stroke-width="2"/>
                        <path d="M30 16 Q22 100 40 184" fill="none" stroke="#8a6a35" stroke-width="1" opacity="0.5"/>
                        <path d="M140 16 Q148 100 130 184" fill="none" stroke="#8a6a35" stroke-width="1" opacity="0.5"/>
                        <rect x="24" y="55" width="122" height="10" rx="2" fill="#3a2f1a" stroke="#d49a5b" stroke-width="1"/>
                        <rect x="24" y="135" width="122" height="10" rx="2" fill="#3a2f1a" stroke="#d49a5b" stroke-width="1"/>
                        <ellipse cx="85" cy="184" rx="45" ry="12" fill="#1e1e1e" stroke="#d49a5b" stroke-width="2"/>
                        <text x="85" y="102" text-anchor="middle" fill="#d49a5b" font-size="11" font-weight="700" letter-spacing="1" font-family="Montserrat, sans-serif">DESDE</text>
                        <text x="85" y="118" text-anchor="middle" fill="#d49a5b" font-size="14" font-weight="700" letter-spacing="1" font-family="Montserrat, sans-serif">2026</text>
                    </svg>
                </div>
            </div>
        </div>

        <div class="secao-container">
            <div class="produtos-wrapper" style="justify-content: space-between; display: flex; gap: 20px; flex-wrap: wrap;">

                <div class="product-card" style="flex: 1; height: auto; min-height: 180px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="margin-bottom:10px;">
                        <ellipse cx="12" cy="4" rx="7" ry="2"/>
                        <path d="M5 4c-1 6 -1 10 0 16c0 1.5 3 2.5 7 2.5s7 -1 7 -2.5c1 -6 1 -10 0 -16"/>
                        <path d="M4.3 8.5h15.4"/>
                        <path d="M4.3 15.5h15.4"/>
                    </svg>
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Envelhecimento em Carvalho</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Barris selecionados que conferem profundidade, cor e complexidade a cada safra.</div>
                </div>

                <div class="product-card" style="flex: 1; height: auto; min-height: 180px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="margin-bottom:10px;">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M3 12h18"/>
                        <path d="M12 3c2.8 2.6 4.3 5.7 4.3 9s-1.5 6.4 -4.3 9c-2.8 -2.6 -4.3 -5.7 -4.3 -9s1.5 -6.4 4.3 -9Z"/>
                    </svg>
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Importação Exclusiva</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Rótulos garimpados diretamente de destilarias parceiras ao redor do mundo.</div>
                </div>

                <div class="product-card" style="flex: 1; height: auto; min-height: 180px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#d49a5b" stroke-width="1.6" style="margin-bottom:10px;">
                        <circle cx="12" cy="9" r="6"/>
                        <path d="M9 14.2 7 21l5 -3 5 3 -2 -6.8"/>
                        <path d="M9.5 9l1.8 1.8l3.2 -3.6"/>
                    </svg>
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Selo de Autenticidade</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Cada garrafa passa por verificação de procedência antes de chegar até você.</div>
                </div>

            </div>
        </div>

        <div class="secao-container">
            <div class="titulo-pagina">
                <h2>Amostras de Prestígio</h2>
                <p style="color: #ffffff; opacity: 0.9;">Uma breve apresentação do padrão de excelência do nosso acervo atual.</p>
            </div>

            <div class="produtos-wrapper" style="justify-content: space-between; display: flex; gap: 20px; flex-wrap: wrap;">
                <div class="product-card card-corners" style="flex: 1; min-width: 280px; max-width: 49% !important; height: auto; min-height: 380px;">
                    <div class="product-image-wrapper" style="height: 260px !important; padding: 0; overflow: hidden; background: none; border: none;">
                        <img src="img/whisky 6.jpg" alt="Ballantine's Finest" style="width: 100%; height: 100%; object-fit: contain; background-color: #151515; border-radius: 4px;">
                    </div>
                    <div class="product-info">
                        <div class="product-title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 6px;">Ballantine's Finest</div>
                        <div class="product-details" style="color: #ffffff; opacity: 0.9;">Edição Limitada em Barris de Xerez.</div>
                    </div>
                </div>

                <div class="product-card card-corners" style="flex: 1; min-width: 280px; max-width: 49% !important; height: auto; min-height: 380px; padding: 20px;">
                    <div class="product-image-wrapper" style="height: 260px !important; padding: 0; overflow: hidden; background-color:#151515; border: none; display:flex; align-items:center; justify-content:center;">
                        <svg width="120" height="220" viewBox="0 0 120 220">
                            <rect x="46" y="4" width="28" height="18" rx="2" fill="#c9a35f" stroke="#8a6a35" stroke-width="1"/>
                            <rect x="49" y="22" width="22" height="16" fill="#d4b57a" stroke="#8a6a35" stroke-width="0.75"/>
                            <path d="M49 38 L71 38 Q84 50 86 70 Q92 90 92 115 Q92 190 60 202 Q28 190 28 115 Q28 90 34 70 Q36 50 49 38 Z"
                                  fill="#3a1414" stroke="#d49a5b" stroke-width="1.5"/>
                            <ellipse cx="60" cy="70" rx="24" ry="6" fill="none" stroke="#d49a5b" stroke-width="1"/>
                            <g transform="translate(60 118)">
                                <path d="M0 -26 L20 -14 L20 10 Q20 24 0 30 Q-20 24 -20 10 L-20 -14 Z" fill="#4a1c1c" stroke="#d49a5b" stroke-width="1.5"/>
                                <text x="0" y="1" text-anchor="middle" fill="#d49a5b" font-size="6.5" font-weight="700" letter-spacing="0.4" font-family="Montserrat, sans-serif">RESERVA</text>
                                <text x="0" y="9" text-anchor="middle" fill="#d49a5b" font-size="6.5" font-weight="700" letter-spacing="0.4" font-family="Montserrat, sans-serif">ESPECIAL</text>
                            </g>
                        </svg>
                    </div>
                    <div class="product-info">
                        <div class="product-title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 6px;">Coleção Borgesville Reserva</div>
                        <div class="product-details" style="color: #ffffff; opacity: 0.9;">Blend exclusivo, envelhecido 18 anos em carvalho americano.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>