import { app, auth } from './config/firebase-config.js';

import {
    createUserWithEmailAndPassword
} from "https://www.gstatic.com/firebasejs/13.5.0/firebase-auth.js";

import {
    signInWithEmailAndPassword
} from "https://www.gstatic.com/firebasejs/13.5.0/firebase-auth.js";

import {
    onAuthStateChanged
} from "https://www.gstatic.com/firebasejs/13.5.0/firebase-auth.js";

import {
    signOut
} from "https://www.gstatic.com/firebasejs/13.5.0/firebase-auth.js";

console.log('Firebase inicializado:', app);
console.log('Firebase Authentication:', auth);

const listaProducoes = document.getElementById('listaProducoes');
const pesquisaTitulo = document.getElementById('pesquisaTitulo');
const filtroTipo = document.getElementById('filtroTipo');
const filtroStatus = document.getElementById('filtroStatus');
const formularioProducao = document.getElementById('formularioProducao');
const mostrarFormularioButton = document.getElementById('mostrarFormularioButton');
const salvarProducaoButton = document.getElementById('salvarProducaoButton');

let producaoEmEdicao = null;
let producoesCarregadas = [];

mostrarFormularioButton.addEventListener('click', () => {
    formularioProducao.hidden = !formularioProducao.hidden;

    mostrarFormularioButton.textContent = formularioProducao.hidden
        ? 'Adicionar produção'
        : 'Fechar formulário';
});

formularioProducao.addEventListener('submit', async (event) => {
    event.preventDefault();

    try {
        const usuario = auth.currentUser;

        if (!usuario) {
            throw new Error('Você precisa estar conectado para cadastrar uma produção.');
        }

        const token = await usuario.getIdToken();

        const dados = {
            id: producaoEmEdicao,
            titulo: document.getElementById('titulo').value,
            tipo: document.getElementById('tipo').value,
            genero: document.getElementById('genero').value,
            anoLancamento: document.getElementById('anoLancamento').value,
            diretorCriador: document.getElementById('diretorCriador').value,
            duracaoMinutos: document.getElementById('duracaoMinutos').value,
            totalTemporadas: document.getElementById('totalTemporadas').value,
            status: document.getElementById('status').value,
            avaliacao: document.getElementById('avaliacao').value,
            dataVisualizacao: document.getElementById('dataVisualizacao').value,
            observacoes: document.getElementById('observacoes').value
        };

        const url = producaoEmEdicao
            ? 'php/api/atualizar-producao.php'
            : 'php/api/cadastrar-producao.php';

        const resposta = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        if (!resposta.ok) {
            throw new Error(resultado.erro || 'Erro ao cadastrar produção.');
        }

        alert(resultado.mensagem);

        formularioProducao.reset();

        producaoEmEdicao = null;

        salvarProducaoButton.textContent = 'Cadastrar produção';

        controlarCampos();
        carregarProducoes();

    } catch (erro) {
        console.error(erro);
        alert(erro.message || 'Não foi possível cadastrar a produção.');
    }
});


async function carregarProducoes() {
    const usuario = auth.currentUser;

    if (!usuario) {
        return;
    }

    try {
        const token = await usuario.getIdToken();

        const resposta = await fetch('php/api/listar-producoes.php', {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });

        if (!resposta.ok) {
            throw new Error('Erro ao buscar produções.');
        }

        const producoes = await resposta.json();

        producoesCarregadas = producoes;

        atualizarResumo(producoes);
        exibirProducoes(producoes);

    } catch (erro) {
        console.error(erro);

        listaProducoes.innerHTML = `
            <p>Não foi possível carregar as produções.</p>
        `;
    }
}

function atualizarResumo(producoes) {
    document.getElementById('totalProducoes').textContent =
        producoes.length;

    document.getElementById('totalQueroAssistir').textContent =
        producoes.filter(producao => producao.status === 'Quero assistir').length;

    document.getElementById('totalAssistindo').textContent =
        producoes.filter(producao => producao.status === 'Assistindo').length;

    document.getElementById('totalConcluido').textContent =
        producoes.filter(producao => producao.status === 'Concluído').length;
}

function escaparHTML(valor) {
    return String(valor ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function exibirProducoes(producoes) {
    listaProducoes.innerHTML = '';

    if (producoes.length === 0) {
        listaProducoes.innerHTML = `
            <p>Nenhuma produção encontrada.</p>
        `;
        return;
    }

    producoes.forEach(producao => {
        const item = document.createElement('div');

        item.classList.add('producao-item');


        item.innerHTML = `
            <div class="producao-cabecalho">
                <h3>${escaparHTML(producao.titulo)}</h3>
                <span class="producao-status">${escaparHTML(producao.status)}</span>
            </div>

            <p class="producao-categoria">
                ${escaparHTML(producao.tipo)} · ${escaparHTML(producao.genero || 'Gênero não informado')} · ${escaparHTML(producao.ano_lancamento || 'Ano não informado')}
            </p>

            <div class="producao-detalhes">
                <p>
                    <strong>Diretor/Criador:</strong>
                    ${escaparHTML(producao.diretor_criador || 'Não informado')}
                </p>

                ${producao.tipo === 'Filme' ? `
                    <p>
                        <strong>Duração:</strong>
                        ${escaparHTML(producao.duracao_minutos ? producao.duracao_minutos + ' minutos' : 'Não informada')}
                    </p>
                ` : `
                    <p>
                        <strong>Temporadas:</strong>
                        ${escaparHTML(producao.total_temporadas || 'Não informadas')}
                    </p>
                `}

                <p>
                    <strong>Avaliação:</strong>
                    ${escaparHTML(producao.avaliacao !== null ? producao.avaliacao + '/10' : 'Não avaliado')}
                </p>

                <p>
                    <strong>Data de visualização:</strong>
                    ${escaparHTML(producao.data_visualizacao || 'Não informada')}
                </p>
            </div>

            ${producao.observacoes ? `
                <p class="producao-observacoes">
                    <strong>Observações:</strong> ${escaparHTML(producao.observacoes)}
                </p>
            ` : ''}

            <div class="producao-acoes">
                <button type="button" class="editarButton" data-id="${escaparHTML(producao.id)}">
                    Editar
                </button>

                <button type="button" class="excluirButton" data-id="${escaparHTML(producao.id)}">
                    Excluir
                </button>
            </div>
        `;


        listaProducoes.appendChild(item);
    });
}

function filtrarProducoes() {
    const tituloPesquisa = pesquisaTitulo.value
        .trim()
        .toLowerCase();

    const tipoSelecionado = filtroTipo.value;
    const statusSelecionado = filtroStatus.value;

    const producoesFiltradas = producoesCarregadas.filter(producao => {
        const correspondeTitulo = producao.titulo
            .toLowerCase()
            .includes(tituloPesquisa);

        const correspondeTipo = tipoSelecionado === ''
            || producao.tipo === tipoSelecionado;

        const correspondeStatus = statusSelecionado === ''
            || producao.status === statusSelecionado;

        return correspondeTitulo
            && correspondeTipo
            && correspondeStatus;
    });

    exibirProducoes(producoesFiltradas);
}

listaProducoes.addEventListener('click', async (event) => {
    const botaoEditar = event.target.closest('.editarButton');
    const botaoExcluir = event.target.closest('.excluirButton');

    if (!botaoEditar && !botaoExcluir) {
        return;
    }

    const botao = botaoEditar || botaoExcluir;

    const id = botao.dataset.id;

    if (botaoExcluir) {
        const confirmar = confirm(
            'Tem certeza de que deseja excluir esta produção?'
        );

        if (!confirmar) {
            return;
        }

        const usuario = auth.currentUser;

        if (!usuario) {
            alert('Você precisa estar conectado para excluir uma produção.');
            return;
        }

        const token = await usuario.getIdToken();

        const resposta = await fetch('php/api/excluir-producao.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({
                id: id
            })
        });

        const resultado = await resposta.json();

        if (!resposta.ok) {
            throw new Error(resultado.erro || 'Erro ao excluir produção.');
        }

        alert(resultado.mensagem);

        carregarProducoes();

        return;
    }

    const producao = producoesCarregadas.find(
        item => item.id == id
    );

    if (!producao) {
        alert('Produção não encontrada.');
        return;
    }

    producaoEmEdicao = producao.id;

    salvarProducaoButton.textContent = 'Salvar alterações';

    formularioProducao.hidden = false;
    mostrarFormularioButton.textContent = 'Fechar formulário';

    document.getElementById('titulo').value = producao.titulo;
    document.getElementById('tipo').value = producao.tipo;
    document.getElementById('genero').value = producao.genero || '';
    document.getElementById('anoLancamento').value = producao.ano_lancamento || '';
    document.getElementById('diretorCriador').value = producao.diretor_criador || '';
    document.getElementById('duracaoMinutos').value = producao.duracao_minutos || '';
    document.getElementById('totalTemporadas').value = producao.total_temporadas || '';
    document.getElementById('status').value = producao.status;
    document.getElementById('avaliacao').value = producao.avaliacao ?? '';
    document.getElementById('dataVisualizacao').value = producao.data_visualizacao || '';
    document.getElementById('observacoes').value = producao.observacoes || '';

    controlarCampos();

    console.log('Produção selecionada:', producao);
});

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

const cadastrarButton = document.getElementById('cadastrarButton');

const mensagemAutenticacao = document.getElementById('mensagemAutenticacao');

cadastrarButton.addEventListener('click', async () => {

    const email = document.getElementById('email').value.trim();
    const senha = document.getElementById('senha').value;

    try {

        const resultado = await createUserWithEmailAndPassword(
            auth,
            email,
            senha
        );

        mensagemAutenticacao.textContent =
            'Conta criada com sucesso!';

        console.log('Usuário cadastrado:', resultado.user);

    } catch (erro) {

        console.error(erro);

        mensagemAutenticacao.textContent =
            'Não foi possível criar a conta. Verifique os dados informados.';

    }

});

const loginButton = document.getElementById('loginButton');

loginButton.addEventListener('click', async () => {

    const email = document.getElementById('email').value.trim();
    const senha = document.getElementById('senha').value;

    try {

        const resultado = await signInWithEmailAndPassword(
            auth,
            email,
            senha
        );

        mensagemAutenticacao.textContent =
            'Login realizado com sucesso!';

        console.log('Usuário autenticado:', resultado.user);

    } catch (erro) {

        console.error(erro);

        mensagemAutenticacao.textContent =
            'Não foi possível entrar. Verifique seu e-mail e senha.';

    }

});

const formularioAutenticacao = document.getElementById('formularioAutenticacao');

const informacoesUsuario = document.getElementById('informacoesUsuario');

const usuarioLogado = document.getElementById('usuarioLogado');

onAuthStateChanged(auth, (usuario) => {

    if (usuario) {
        carregarProducoes();

        formularioAutenticacao.hidden = true;
        informacoesUsuario.hidden = false;

        usuarioLogado.textContent = `Conectado como: ${usuario.email}`;

    } else {
        formularioAutenticacao.hidden = false;
        informacoesUsuario.hidden = true;

        usuarioLogado.textContent = '';

        listaProducoes.innerHTML = '';

        producoesCarregadas = [];

        atualizarResumo([]);
    }

});

const logoutButton = document.getElementById('logoutButton');

logoutButton.addEventListener('click', async () => {

    try {

        await signOut(auth);

        mensagemAutenticacao.textContent =
            'Você saiu da sua conta.';

    } catch (erro) {

        console.error(erro);

        mensagemAutenticacao.textContent =
            'Não foi possível sair da conta.';

    }

});

pesquisaTitulo.addEventListener('input', filtrarProducoes);

filtroTipo.addEventListener('change', filtrarProducoes);

filtroStatus.addEventListener('change', filtrarProducoes);