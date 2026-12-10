fetch('php/api/listar-producoes.php')
    .then(resposta => resposta.json())
    .then(producoes => {
        console.log(producoes);
    })
    .catch(erro => {
        console.error('Erro ao buscar produções:', erro);
    });