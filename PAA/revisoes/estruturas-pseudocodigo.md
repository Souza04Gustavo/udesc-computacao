# Estruturas de dados — pseudocódigos e custos

Convenção: vetores começam em 0 quando usam aritmética modular (circulares); "erro" = retornar falha (estrutura cheia/vazia).

---

## 1. Lista sequencial (vetor)
```
CRIAR-LISTA(cap)
    L.dados = novo vetor[0..cap-1]
    L.tam = 0
    L.cap = cap
    return L

INSERIR-LISTA(L, pos, x)              // pos em 0..L.tam
    if L.tam == L.cap or pos < 0 or pos > L.tam: erro
    for k = L.tam downto pos + 1      // desloca para a direita
        L.dados[k] = L.dados[k-1]
    L.dados[pos] = x
    L.tam = L.tam + 1

REMOVER-LISTA(L, pos)                 // pos em 0..L.tam-1
    if L.tam == 0 or pos < 0 or pos >= L.tam: erro
    x = L.dados[pos]
    for k = pos to L.tam - 2          // desloca para a esquerda
        L.dados[k] = L.dados[k+1]
    L.tam = L.tam - 1
    return x
```
- Inserir/remover no **fim**: O(1). No **início ou no meio**: O(n) (deslocamentos).

---

## 2. Pilha sequencial (vetor)
```
CRIAR-PILHA(cap)
    S.dados = novo vetor[0..cap-1];  S.topo = 0;  S.cap = cap

PILHA-VAZIA(S):  return S.topo == 0

PUSH(S, x)
    if S.topo == S.cap: erro "overflow"
    S.dados[S.topo] = x
    S.topo = S.topo + 1

POP(S)
    if PILHA-VAZIA(S): erro "underflow"
    S.topo = S.topo - 1
    return S.dados[S.topo]
```
(topo = próxima posição livre = quantidade de elementos.)

---

## 3. Fila simplesmente encadeada
```
nó: { dado, prox }
fila Q: { inicio, fim, tam }

CRIAR-FILA()
    Q.inicio = NIL;  Q.fim = NIL;  Q.tam = 0

ENQUEUE(Q, x)                        // insere no FIM
    n = novo nó;  n.dado = x;  n.prox = NIL
    if Q.fim == NIL                  // fila vazia
        Q.inicio = n
    else
        Q.fim.prox = n
    Q.fim = n
    Q.tam = Q.tam + 1

DEQUEUE(Q)                           // remove do INÍCIO
    if Q.inicio == NIL: erro "underflow"
    n = Q.inicio
    x = n.dado
    Q.inicio = n.prox
    if Q.inicio == NIL               // ficou vazia
        Q.fim = NIL
    liberar(n)
    Q.tam = Q.tam - 1
    return x

DESTRUIR-FILA(Q)                     // O(n)
    n = Q.inicio
    while n ≠ NIL
        aux = n;  n = n.prox;  liberar(aux)
```
- Precisa do ponteiro **fim** para o enqueue ser O(1).

---

## 4. Fila genérica circular (vetor, com contador)
```
fila Q: { dados (void*), inicio, fim, cap, tam, tam_dado }

CRIAR-FILA-CIRC(cap, tam_dado)
    if cap <= 0 or tam_dado <= 0: erro
    Q.dados = alocar(cap * tam_dado)
    Q.inicio = 0;  Q.fim = 0;  Q.tam = 0
    Q.cap = cap;  Q.tam_dado = tam_dado

ENQUEUE-CIRC(Q, d)                   // d = ponteiro para o dado
    if Q.tam == Q.cap: erro "cheia"
    destino = Q.dados + Q.fim * Q.tam_dado
    copiar(destino, d, Q.tam_dado)   // memcpy
    Q.fim = (Q.fim + 1) mod Q.cap
    Q.tam = Q.tam + 1

DEQUEUE-CIRC(Q, saida)
    if Q.tam == 0: erro "vazia"
    origem = Q.dados + Q.inicio * Q.tam_dado
    copiar(saida, origem, Q.tam_dado)
    Q.inicio = (Q.inicio + 1) mod Q.cap
    Q.tam = Q.tam - 1
```
- Vazia: tam = 0; cheia: tam = cap (com contador usa as cap posições).
- Versão do livro (sem contador): vazia se inicio == fim; cheia se inicio == fim + 1 → cabe cap − 1.

---

## 5. Deque (vetor circular)
```
deque D: { dados, inicio, tam, cap }

INIT-DEQUE(D, cap)
    if cap <= 0: erro
    D.dados = novo vetor[0..cap-1]
    D.inicio = 0;  D.tam = 0;  D.cap = cap

INSERIR-INICIO(D, x)
    if D.tam == D.cap: erro "cheia"
    D.inicio = (D.inicio - 1 + D.cap) mod D.cap     // anda uma casa para trás
    D.dados[D.inicio] = x
    D.tam = D.tam + 1

INSERIR-FIM(D, x)
    if D.tam == D.cap: erro "cheia"
    pos = (D.inicio + D.tam) mod D.cap
    D.dados[pos] = x
    D.tam = D.tam + 1

REMOVER-INICIO(D)
    if D.tam == 0: erro "vazia"
    x = D.dados[D.inicio]
    D.inicio = (D.inicio + 1) mod D.cap
    D.tam = D.tam - 1
    return x

REMOVER-FIM(D)
    if D.tam == 0: erro "vazia"
    pos = (D.inicio + D.tam - 1) mod D.cap          // último elemento
    x = D.dados[pos]
    D.tam = D.tam - 1
    return x
```

---

## 6. Lista duplamente encadeada
```
nó: { dado, prox, ant }
lista L: { head, tail, tam }

CRIAR-LISTA-DUPLA()
    L.head = NIL;  L.tail = NIL;  L.tam = 0

INSERIR-INICIO(L, x)
    n = novo nó;  n.dado = x
    n.ant = NIL;  n.prox = L.head
    if L.head ≠ NIL: L.head.ant = n
    else:            L.tail = n          // lista estava vazia
    L.head = n
    L.tam = L.tam + 1

INSERIR-FIM(L, x)
    n = novo nó;  n.dado = x
    n.prox = NIL;  n.ant = L.tail
    if L.tail ≠ NIL: L.tail.prox = n
    else:            L.head = n
    L.tail = n
    L.tam = L.tam + 1

INSERIR-POS(L, pos, x)                   // pos em 0..L.tam
    if pos == 0: return INSERIR-INICIO(L, x)
    if pos == L.tam: return INSERIR-FIM(L, x)
    c = L.head
    for i = 1 to pos: c = c.prox         // anda até a posição: O(n)
    n = novo nó;  n.dado = x
    n.ant = c.ant;  n.prox = c
    c.ant.prox = n
    c.ant = n
    L.tam = L.tam + 1

REMOVER-NO(L, n)                         // recebe o ponteiro do nó: O(1)
    if n.ant ≠ NIL: n.ant.prox = n.prox
    else:           L.head = n.prox
    if n.prox ≠ NIL: n.prox.ant = n.ant
    else:            L.tail = n.ant
    liberar(n)
    L.tam = L.tam - 1

REMOVER-INICIO(L):  if L.head == NIL: erro;  REMOVER-NO(L, L.head)
REMOVER-FIM(L):     if L.tail == NIL: erro;  REMOVER-NO(L, L.tail)

BUSCAR(L, k)                             // O(n)
    n = L.head
    while n ≠ NIL and n.dado ≠ k: n = n.prox
    return n
```
- Remover por **valor** = BUSCAR (O(n)) + REMOVER-NO (O(1)) = O(n).

---

## 7. Tabela de custos (inserir e remover)
| Estrutura | Inserir | Remover | Observação |
|---|---|---|---|
| Lista sequencial (vetor) | fim O(1); início/meio **O(n)** | fim O(1); início/meio **O(n)** | desloca elementos |
| Pilha sequencial | push **O(1)** | pop **O(1)** | só no topo |
| Fila simplesmente encadeada | enqueue (fim) **O(1)** | dequeue (início) **O(1)** | precisa de ponteiro `fim` |
| Fila circular (vetor) | enqueue **O(1)** | dequeue **O(1)** | índices com `mod cap` |
| Deque (vetor circular) | início/fim **O(1)** | início/fim **O(1)** | (início − 1 + cap) mod cap |
| Lista duplamente encadeada | início/fim **O(1)**; posição k **O(n)** | dado o nó, início ou fim **O(1)**; por valor/posição **O(n)** | O(n) vem de achar o nó |
| Lista simplesmente encadeada (comparação) | início **O(1)**; fim O(1) com tail | início **O(1)**; fim/nó qualquer **O(n)** | precisa achar o anterior |

| Operação auxiliar | Custo |
|---|---|
| criar/init | O(1) |
| is_empty | O(1) |
| size com contador | O(1) |
| size percorrendo nós | O(n) |
| destroy (encadeadas) | O(n) |
| buscar | O(n) |
