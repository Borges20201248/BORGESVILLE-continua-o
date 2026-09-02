<?php
require_once 'conexao.php';
require_once 'funcoes.php'; 
include 'header.php';
?>
    <main class="content">
        <div class="titulo-pagina">
            <h2>A BORGESVILLE</h2>
            <p>Onde o requinte encontra a autenticidade</p>
        </div>

        <div style="background: #171311; border: 1px solid rgba(198, 134, 66, 0.15); padding: 50px 40px; max-width: 1000px; margin: 0 auto 0 auto; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);">
            <div style="display:flex; align-items:center; gap:36px; flex-wrap:wrap;">
                <div style="flex:1; min-width:280px;">
                    <h3 style="color: #d49a5b; margin-bottom: 25px; font-size: 1.8rem; letter-spacing: 2px;">Nossa Jornada</h3>
                    <p style="color: #cbbcb0; margin-bottom: 20px; font-size: 1.1rem; text-align: justify;">
                        Fundada em <strong>2026</strong>, a <strong>BORGESVILLE</strong> nasceu do desejo de selecionar e entregar o que há de melhor no mercado de destilados. Nossa proposta é oferecer garrafas que transformam momentos simples em experiências memoráveis.
                    </p>
                    <p style="color: #cbbcb0; font-size: 1.1rem; text-align: justify; margin-bottom:0;">
                        Não comercializamos apenas produtos; nós prezamos pela máxima qualidade. Cada garrafa de Whisky envelhecido, cada Vodka de pureza incomparável e cada Licor complexo é escolhido a dedo para garantir que você receba exatamente o melhor, com atendimento focado e dedicado exclusivamente a quem está no Paraná.
                    </p>
                </div>

                <div style="flex-shrink:0;">
                    <svg width="150" height="190" viewBox="0 0 150 190" aria-hidden="true">
                        <ellipse cx="75" cy="14" rx="48" ry="12" fill="#1e1e1e" stroke="#d49a5b" stroke-width="2"/>
                        <path d="M27 14 Q20 88 36 160 Q75 174 114 160 Q130 88 123 14"
                              fill="#120f0d" stroke="#d49a5b" stroke-width="2"/>
                        <rect x="21" y="48" width="108" height="9" rx="2" fill="#3a2f1a" stroke="#d49a5b" stroke-width="1"/>
                        <rect x="21" y="118" width="108" height="9" rx="2" fill="#3a2f1a" stroke="#d49a5b" stroke-width="1"/>
                        <ellipse cx="75" cy="160" rx="39" ry="10" fill="#1e1e1e" stroke="#d49a5b" stroke-width="2"/>
                        <text x="75" y="88" text-anchor="middle" fill="#d49a5b" font-size="10" font-weight="700" letter-spacing="1" font-family="Montserrat, sans-serif">BORGES</text>
                        <text x="75" y="102" text-anchor="middle" fill="#d49a5b" font-size="10" font-weight="700" letter-spacing="1" font-family="Montserrat, sans-serif">VILLE</text>
                    </svg>
                </div>
            </div>
        </div>

        <svg class="waveform-divider" viewBox="0 0 1000 26" preserveAspectRatio="none" style="max-width:1000px; margin:0 auto; display:block; background-color:#1e1e1e;" aria-hidden="true">
            <polyline points="0,13 60,13 75,4 90,22 105,8 120,18 135,13 200,13 220,2 235,24 250,13 1000,13"
                      fill="none" stroke="#d49a5b" stroke-width="1" opacity="0.4"/>
        </svg>

        <div style="background: #171311; border: 1px solid rgba(198, 134, 66, 0.15); padding: 50px 40px; max-width: 1000px; margin: 0 auto 40px auto; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);">
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-12 col-md-5 d-flex justify-content-center">
                    <div style="width: 280px; height: 360px; border: 2px solid #d49a5b; background: radial-gradient(circle, #261f1b 0%, #120f0d 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.5);">
                        <img src="img/borges 1.jpg" alt="Luis Eduardo Borges" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top:0; left:0;">
                    </div>
                </div>

                <div class="col-12 col-md-7 text-start">
                    <h3 style="color: #d49a5b; margin-bottom: 5px; font-size: 1.8rem; letter-spacing: 2px;">O Fundador</h3>
                    <h4 style="color: #e5dac9; font-weight: 500; font-size: 1.1rem; margin-bottom: 20px; letter-spacing: 1px;">Luis Eduardo Borges</h4>
                    <p style="color: #cbbcb0; margin-bottom: 15px; text-align: justify;">
                        Por trás da BORGESVILLE está a visão de <strong>Luis Eduardo Borges</strong>. Aos 19 anos, movido por uma paixão genuína pela arte das vendas e pelo comércio, Luis decidiu transformar seu entusiasmo em um negócio sério e refinado.
                    </p>
                    <p style="color: #cbbcb0; text-align: justify;">
                        Com um olhar apurado e focado principalmente no setor de bebidas premium, ele lidera a empresa com um único objetivo inegociável: oferecer um <strong>atendimento de ponta</strong>. Para o Luis, cada cliente merece uma atenção única e uma experiência de compra impecável, do primeiro clique até a entrega.
                    </p>
                </div>
            </div>
        </div>

        <div class="container text-center my-5 p-4" style="background: rgba(23, 19, 17, 0.6); border: 1px solid rgba(198, 134, 66, 0.1); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); position:relative; overflow:hidden;">
            <svg width="70" height="70" viewBox="0 0 70 70" style="position:absolute; top:-15px; right:-15px; opacity:0.5;" aria-hidden="true">
                <circle cx="35" cy="35" r="30" fill="none" stroke="#d49a5b" stroke-width="1.5" stroke-dasharray="4 3"/>
                <circle cx="35" cy="35" r="21" fill="none" stroke="#d49a5b" stroke-width="1"/>
            </svg>
            <div class="row g-3 justify-content-center" style="position:relative;">
                <div class="col-12 col-sm-4">
                    <h5 class="fw-bold display-6" style="color: #d49a5b;">100%</h5>
                    <p class="text-uppercase small px-2" style="color: #d49a5b; font-weight: 600; margin-bottom: 0;">Rótulos Originais</p>
                </div>
                <div class="col-12 col-sm-4">
                    <h5 class="fw-bold display-6" style="color: #d49a5b;">Exclusivo</h5>
                    <p class="text-uppercase small px-2" style="color: #d49a5b; font-weight: 600; margin-bottom: 0;">Atendimento Apenas no Paraná</p>
                </div>
                <div class="col-12 col-sm-4">
                    <h5 class="fw-bold display-6" style="color: #d49a5b;">Foco</h5>
                    <p class="text-uppercase small px-2" style="color: #d49a5b; font-weight: 600; margin-bottom: 0;">Atendimento de Ponta</p>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>