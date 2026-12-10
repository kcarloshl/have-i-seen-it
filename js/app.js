const listaProducoes = document.getElementById('listaProducoes');

function carregarProducoes() {
    fetch('php/api/listar-producoes.php')
        .then(resposta => {
            if (!resposta.ok) {
                throw new Error('Erro ao buscar produções.');
            }

            return resposta.json();
        })
        .then(producoes => {

            listaProducoes.innerHTML = '';

            if (producoes.length === 0) {
                listaProducoes.innerHTML = `
                    <p>Nenhuma produção cadastrada.</p>
                `;

                return;
            }

            producoes.forEach(producao => {
                const item = document.createElement('div');

                item.innerHTML = `
                    <h3>${producao.titulo}</h3>
                    <p>Tipo: ${producao.tipo}</p>
                    <p>Status: ${producao.status}</p>
                `;

                listaProducoes.appendChild(item);
            });

        })
        .catch(erro => {
            console.error(erro);

            listaProducoes.innerHTML = `
                <p>Não foi possível carregar as produções.</p>
            `;
        });
}

carregarProducoes();