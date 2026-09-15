/**
 * @typedef {Object} Produto
 * @property {number} id
 * @property {string} nome
 * @property {string} categoria
 * @property {number} preco
 * @property {string} descricao
 * @property {number} quantidade_estoque
 */

function switchTab(type) {
    var formLogin = document.getElementById('form-login');
    var formRegister = document.getElementById('form-register');
    
    var btnLogin = document.getElementById('tab-login');
    var btnRegister = document.getElementById('tab-register');

    if (type === 'login') {
        if (formLogin) formLogin.classList.add('active');
        if (formRegister) formRegister.classList.remove('active');
        
        if (btnLogin) btnLogin.classList.add('active');
        if (btnRegister) btnRegister.classList.remove('active');
    } else {
        if (formRegister) formRegister.classList.add('active');
        if (formLogin) formLogin.classList.remove('active');
        
        if (btnRegister) btnRegister.classList.add('active');
        if (btnLogin) btnLogin.classList.remove('active');
    }
}

async function processarDadosBorgesville() {
    try {
        const resposta = await fetch('api_produtos.php');
        if (!resposta.ok) {
            throw new Error(`Erro na requisição: ${resposta.statusText}`);
        }

        /** @type {Produto[]} */
        const produtos = await resposta.json();

        if (!produtos || produtos.length === 0) {
            return;
        }

        const faturamentoTotal = produtos.reduce((acumulador, p) => {
            return acumulador + (Number(p.preco) * Number(p.quantidade_estoque));
        }, 0);

        const whiskies = produtos.filter(p => p.categoria.toLowerCase() === 'whisky');
        const estoqueCritico = produtos.filter(p => p.quantidade_estoque < 3);

        const produtosFormatados = produtos.map(p => ({
            ...p,
            precoFormatado: `R$ ${Number(p.preco).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`,
            statusEstoque: p.quantidade_estoque > 0 ? 'Disponível' : 'Esgotado'
        }));

        console.log("Faturamento Total do Estoque:", faturamentoTotal);
        console.log("Total de Whiskies:", whiskies.length);
        console.log("Produtos com Estoque Crítico:", estoqueCritico.length);
        console.log("Produtos Formatados:", produtosFormatados);

    } catch (erro) {
        console.error("Erro no processamento:", erro);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    processarDadosBorgesville();
});