# Atividade 04 — Cormen, Capítulo 10 (Estruturas de dados elementares)

Relacionado: anotações de 10/09 e 24/09 (pilha, fila, fila circular, deque e lista duplamente encadeada em C).
Legenda: **[FOLHA]** = candidato para a folha A4 da prova.

---

## 10.1 Pilhas e filas
- Conjuntos dinâmicos em que o elemento removido pelo DELETE é **pré-definido**:
  - **Pilha = LIFO** (último a entrar, primeiro a sair). INSERT = **PUSH**, DELETE = **POP** (sem argumento).
  - **Fila = FIFO** (primeiro a entrar, primeiro a sair). INSERT = **ENQUEUE**, DELETE = **DEQUEUE**.

### Pilha em arranjo S[1..n]
- Atributo S.topo = índice do elemento mais recente; pilha = S[1..S.topo]; vazia ⇔ S.topo = 0.
- **Estouro negativo (underflow)**: POP em pilha vazia. **Estouro (overflow)**: S.topo > n.
```
STACK-EMPTY(S): return S.topo == 0
PUSH(S, x):     S.topo = S.topo + 1;  S[S.topo] = x
POP(S):         if STACK-EMPTY(S) error "underflow"
                else S.topo = S.topo - 1;  return S[S.topo + 1]
```
- Todas **O(1)**.

### Fila em arranjo Q[1..n] (circular)
- Q.início = primeiro elemento; Q.fim = **próxima posição livre**; elementos em Q.início, ..., Q.fim − 1, **dando a volta** (após n vem 1).
- **Vazia**: Q.início = Q.fim (inicialmente ambos = 1).
- **Cheia**: Q.início = Q.fim + 1 (ou Q.início = 1 e Q.fim = n) → cabem no máximo **n − 1** elementos (uma posição fica vazia para distinguir cheia de vazia).
```
ENQUEUE(Q, x): Q[Q.fim] = x
               if Q.fim == Q.comprimento then Q.fim = 1 else Q.fim = Q.fim + 1
DEQUEUE(Q):    x = Q[Q.início]
               if Q.início == Q.comprimento then Q.início = 1 else Q.início = Q.início + 1
               return x
```
- Ambas **O(1)**.
- Nas suas anotações (fila circular / deque em C) a mesma ideia aparece com **contador de tamanho** em vez de deixar uma posição vazia, e com aritmética modular [FOLHA]:
  - inserir no fim: `fim = (início + tam) % cap`
  - inserir no início: `início = (início − 1 + cap) % cap`
  - remover do início: `início = (início + 1) % cap`
  - último elemento: `(início + tam − 1) % cap`

### Exercícios clássicos (10.1)
- **10.1-2** Duas pilhas em um arranjo A[1..n]: uma cresce a partir de A[1] para a direita, outra a partir de A[n] para a esquerda; estouro só quando os topos se encontram (total = n). PUSH/POP O(1).
- **10.1-4** Detectar erros: underflow se início = fim; overflow se início = fim + 1 (circular).
- **10.1-5** Deque (fila de dupla extremidade) em arranjo circular: inserir/remover no início e no fim, todas O(1).
- **10.1-6** **Fila com duas pilhas** (entrada e saída): ENQUEUE = push na pilha de entrada, O(1); DEQUEUE = pop da saída; se a saída estiver vazia, transfere tudo da entrada para a saída → pior caso **O(n)**, mas **O(1) amortizado** (cada elemento é movido no máximo uma vez).
- **10.1-7** **Pilha com duas filas**: PUSH O(1) (enfileira); POP **O(n)** (desenfileira n−1 para a outra fila e retira o último). (Ou o inverso: PUSH O(n) e POP O(1).)

---

## 10.2 Listas ligadas
- Ordem linear determinada por **ponteiros** em cada objeto (no arranjo é pelos índices).
- **Lista duplamente ligada**: cada nó tem chave, **próximo** e **anterior**; L.início aponta para o primeiro; lista vazia ⇔ L.início = NIL.
- Variações: **simplesmente** ou **duplamente** ligada; **ordenada** ou não; **circular** ou não (circular: anterior do início aponta para o fim e próximo do fim aponta para o início).

```
LIST-SEARCH(L, k):           // Θ(n) no pior caso
    x = L.início
    while x ≠ NIL and x.chave ≠ k
        x = x.próximo
    return x

LIST-INSERT(L, x):           // insere no início, O(1)
    x.próximo = L.início
    if L.início ≠ NIL
        L.início.anterior = x
    L.início = x
    x.anterior = NIL

LIST-DELETE(L, x):           // recebe ponteiro para x, O(1)
    if x.anterior ≠ NIL
        x.anterior.próximo = x.próximo
    else L.início = x.próximo
    if x.próximo ≠ NIL
        x.próximo.anterior = x.anterior
```
- Remover **por chave** = SEARCH + DELETE = **Θ(n)**.

### Sentinelas
- Objeto fictício **L.nil** no lugar de NIL → a lista vira **circular duplamente ligada com sentinela**: L.nil.próximo = início, L.nil.anterior = fim; lista vazia = só a sentinela apontando para si mesma. Elimina L.início e os testes de borda.
```
LIST-DELETE'(L, x):  x.anterior.próximo = x.próximo
                     x.próximo.anterior = x.anterior
LIST-INSERT'(L, x):  x.próximo = L.nil.próximo
                     L.nil.próximo.anterior = x
                     L.nil.próximo = x
                     x.anterior = L.nil
```
- Sentinelas **raramente mudam o tempo assintótico**: simplificam o código e reduzem constantes; custam memória extra (ruim com muitas listas pequenas).

### Exercícios clássicos (10.2)
- **10.2-1** Lista simplesmente ligada: INSERT no início **O(1)**; DELETE de um nó **O(n)** (precisa achar o anterior).
- **10.2-2** Pilha com lista simplesmente ligada: push e pop **no início** → O(1).
- **10.2-3** Fila com lista simplesmente ligada: guardar ponteiros **início e fim**; enqueue no fim, dequeue no início → O(1). (É exatamente a fila encadeada com `front` e `rear` das suas anotações.)
- **10.2-4** Tirar o teste x ≠ L.nil do SEARCH: colocar k na sentinela (L.nil.chave = k) → o laço sempre para.
- **10.2-6** UNION em O(1): listas circulares (ou com ponteiro para o fim) → emenda o fim de uma no início da outra.
- **10.2-7** Inverter lista simplesmente ligada em Θ(n) com espaço O(1): percorrer com três ponteiros (anterior, atual, próximo) invertendo cada `próximo`.
- **10.2-8** Lista "XOR": cada nó guarda np = próximo XOR anterior; dá para inverter em O(1) trocando início e fim.

### Problema 10-1 — tempos de pior caso em listas [FOLHA]
(n = tamanho; "duplamente" = com ponteiros início e fim / sentinela.)

| Operação | Não ordenada, simples | Ordenada, simples | Não ordenada, dupla | Ordenada, dupla |
|---|---|---|---|---|
| SEARCH(L, k) | Θ(n) | Θ(n) | Θ(n) | Θ(n) |
| INSERT(L, x) | **O(1)** | Θ(n) | **O(1)** | Θ(n) |
| DELETE(L, x) | Θ(n) | Θ(n) | **O(1)** | **O(1)** |
| SUCCESSOR | Θ(n) | **O(1)** | Θ(n) | **O(1)** |
| PREDECESSOR | Θ(n) | Θ(n) | Θ(n) | **O(1)** |
| MINIMUM | Θ(n) | **O(1)** | Θ(n) | **O(1)** |
| MAXIMUM | Θ(n) | Θ(n) (O(1) com ponteiro de fim) | Θ(n) | Θ(n) (O(1) com ponteiro de fim/sentinela) |

Lógica: **não ordenada** → inserir é O(1) (põe no início), mas achar sucessor/mín/máx exige varrer; **ordenada** → inserir exige achar a posição Θ(n), mas mín/sucessor são vizinhos; **dupla** → remover dado o ponteiro é O(1) porque já tem o anterior.

---

## 10.3 Implementação de ponteiros e objetos (sem ponteiros na linguagem)
- **Vários arranjos**: um arranjo por atributo (chave[], próximo[], anterior[]); um "ponteiro" é um índice; NIL = 0 ou −1.
- **Arranjo único**: cada objeto ocupa um bloco contíguo A[j..k]; ponteiro = índice inicial; atributos = deslocamentos (chave = +0, próximo = +1, anterior = +2). Permite objetos de tamanhos diferentes.
- **Alocação e liberação**: objetos livres ficam numa **lista livre** simplesmente ligada (usa só o arranjo próximo), que funciona **como uma pilha**: o próximo alocado é o último liberado.
  - ALLOCATE-OBJECT = pop da lista livre; FREE-OBJECT = push na lista livre. Ambos **O(1)**.
  - Uma única lista livre pode servir a várias listas.

---

## 10.4 Representação de árvores enraizadas
- **Árvore binária**: cada nó tem **p** (pai), **esquerdo**, **direito**; T.raiz; raiz tem p = NIL; árvore vazia ⇔ T.raiz = NIL.
- **Até k filhos**: filho1, ..., filhok (desperdiça memória se a maioria tiver poucos filhos).
- **Número ilimitado de filhos → filho-esquerdo, irmão-direito** [FOLHA]: cada nó tem p, **filho-esquerdo** (filho mais à esquerda) e **irmão-direito** (próximo irmão). Espaço **O(n)** para qualquer árvore.
- Outras representações: heap em arranjo (cap. 6); só ponteiro para o pai (conjuntos disjuntos, cap. 21).
- **10.4-2/10.4-3**: percorrer/imprimir todos os nós em **O(n)**, recursivo ou não recursivo com **pilha** auxiliar.
- **10.4-4**: em filho-esquerdo/irmão-direito, percorre filho-esquerdo e depois a cadeia de irmãos → O(n).

---

## Ligação com as suas aulas em C (10/09 e 24/09)
- Tabela da aula: **lista** insere/remove em qualquer posição; **pilha** no topo (push/pop); **fila** insere no fim (enqueue) e remove no início (dequeue); **deque** nas duas pontas.
- Implementações que fazem sentido: pilha sequencial ou simplesmente encadeada (dupla não faz sentido); fila sequencial, circular ou simplesmente encadeada; lista sequencial ou encadeada (simples e dupla).
- Funções a ter atenção: **insert, remove, destroy, size, is_empty**.
- Complexidades vistas em aula [FOLHA]:

| Operação | Custo |
|---|---|
| push / pop / enqueue / dequeue / inserir ou remover nas pontas da deque | O(1) |
| size percorrendo os nós | O(n) |
| size com contador guardado na estrutura | O(1) |
| destroy (libera cada nó) | O(n) |
| init | O(1) |
| inserir em posição pos na lista | O(n) (anda até pos) |
| inserir/remover no início ou fim da lista dupla (com head e tail) | O(1) |
