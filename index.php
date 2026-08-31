<?php
require_once 'conexao.php';
require_once 'funcoes.php'; 
include 'header.php';
?>
    <div class="hero-banner">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-text">
                <span class="hero-tag">Borgesville Heritage</span>
                <h1 class="hero-title">Onde a Tradição<br>Encontra a Alta<br>Fidelidade</h1>
                <p class="hero-subtitle">Uma seleção cirúrgica de destilados nobres e engenharia acústica de vanguarda para quem recusa o comum.</p>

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
                    <a href="fones.php" class="btn-secondary">Linha de Fones</a>
                    <a href="sobre.php" class="btn-secondary">Sobre Nós</a>
                </div>
            </div>

            <div class="bottle-wrap" aria-hidden="true">
                <svg width="190" height="290" viewBox="0 0 190 290">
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
        </div>
    </div>

    <svg class="waveform-divider" viewBox="0 0 1150 26" preserveAspectRatio="none" aria-hidden="true">
        <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1150,13"
                  fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
    </svg>

    <div class="content index-container">
        <div class="secao-container">
            <div class="titulo-pagina">
                <h2>A Experiência Borgesville</h2>
                <p style="color: #ffffff; opacity: 0.9;">Curadoria rigorosa, importação exclusiva e refinamento absoluto.</p>
            </div>
            <div class="sobre-texto">
                <p style="color: #ffffff; opacity: 0.95;">Mais do que uma loja, a Borgesville é um manifesto de estilo de vida. Cada item catalogado em nossas páginas passa por uma inspeção meticulosa de autenticidade, proveniência e performance técnica.</p>
                <p style="color: #ffffff; opacity: 0.95;">Seja desfrutando da complexidade sensorial de um malte envelhecido ou isolando-se do mundo com a imersão tridimensional dos nossos sistemas de áudio planares, o nosso foco é entregar o ápice da categoria diretamente à sua porta.</p>
            </div>
        </div>

        <div class="secao-container">
            <div class="produtos-wrapper" style="justify-content: space-between; display: flex; gap: 20px; flex-wrap: wrap;">
                
                <div class="product-card" style="flex: 1; height: auto; min-height: 160px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Áudio Resolução Máxima</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Suporte nativo a codecs avançados (LDAC, aptX HD e FLAC) para reprodução sem perdas.</div>
                </div>

                <div class="product-card" style="flex: 1; height: auto; min-height: 160px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Palco Sonoro Ampliado</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Arquiteturas acústicas projetadas para simular a espacialidade real de caixas de som.</div>
                </div>

                <div class="product-card" style="flex: 1; height: auto; min-height: 160px; padding: 25px; min-width: 280px; max-width: 31% !important; display: flex; flex-direction: column; justify-content: center; border: 1px solid rgba(212, 154, 91, 0.4); text-align: center;">
                    <div class="product-title" style="color: #d49a5b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px; font-weight: 700;">Garantia de Performance</div>
                    <div class="product-details" style="margin: 0; color: #ffffff; opacity: 0.9; font-size: 0.85rem; line-height: 1.5;">Todos os equipamentos passam por testes de resposta de frequência e distorção harmônica.</div>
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

                <div class="product-card card-corners" style="flex: 1; min-width: 280px; max-width: 49% !important; height: auto; min-height: 380px;">
                    <div class="product-image-wrapper" style="height: 260px !important; padding: 0; overflow: hidden; background: none; border: none;">
                        <img src="img/fone 3.jpg" alt="Maestro Pro" style="width: 100%; height: 100%; object-fit: contain; background-color: #151515; border-radius: 4px;">
                    </div>
                    <div class="product-info">
                        <div class="product-title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 6px;">Maestro Pro</div>
                        <div class="product-details" style="color: #ffffff; opacity: 0.9;">Cancelamento Ativo de Ruído e Áudio de Alta Resolução.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>