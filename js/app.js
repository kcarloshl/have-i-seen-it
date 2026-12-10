import { app, auth } from './config/firebase-config.js';

console.log('Firebase inicializado:', app);
console.log('Firebase Authentication:', auth);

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

const tipoProducao = document.getElementById('tipo');

const campoDuracao = document.getElementById('campoDuracao');
const campoTemporadas = document.getElementById('campoTemporadas');

function controlarCampos() {
    if (tipoProducao.value === 'Filme') {
        campoDuracao.hidden = false;
        campoTemporadas.hidden = true;

    } else if (tipoProducao.value === 'Série') {
        campoDuracao.hidden = true;
        campoTemporadas.hidden = false;

    } else {
        campoDuracao.hidden = true;
        campoTemporadas.hidden = true;
    }
}

tipoProducao.addEventListener('change', controlarCampos);

controlarCampos();