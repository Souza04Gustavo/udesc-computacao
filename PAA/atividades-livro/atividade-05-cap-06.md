# Atividade 05 — Cormen, Capítulo 6 (Ordenação por heap)

Relacionado: slide **S04** (heaps, heapsort, filas de prioridade) e anotação de **08/10**.
Legenda: **[FOLHA]** = candidato para a folha A4 da prova.

---

## Visão geral
- Heapsort = **O(n lg n)** (como o merge) **e no lugar** (como a inserção): junta o melhor dos dois.
- Introduz a técnica de usar uma **estrutura de dados (heap)** para gerenciar informação; o heap também serve como **fila de prioridades** eficiente.
- "Heap" aqui **não** é a memória com coleta de lixo (Java/Lisp).

## 6.1 Heaps
- Heap binário = **arranjo visto como árvore binária quase completa**: todos os níveis cheios, exceto talvez o último, preenchido **da esquerda para a direita**.
- Atributos: A.comprimento (tamanho do arranjo) e **A.tamanho-do-heap** (quantos elementos válidos; ≤ comprimento).
- **Índices** [FOLHA]:

| | Livro (base 1) | Slide (base 0) |
|---|---|---|
| raiz | A[1] | A[0] |
| PARENT(i) | ⌊i/2⌋ | ⌊(i−1)/2⌋ |
| LEFT(i) | 2i | 2i + 1 |
| RIGHT(i) | 2i + 1 | 2i + 2 |
| folhas | ⌊n/2⌋+1, ..., n | ⌊n/2⌋, ..., n−1 |

  (Com base 1 dá para calcular com deslocamento de bits: 2i = shift à esquerda.)
- **Propriedade de heap de máximo**: A[PARENT(i)] ≥ A[i] para todo nó ≠ raiz → o **maior está na raiz** e cada subárvore tem a raiz como maior elemento. **Heap de mínimo**: A[PARENT(i)] ≤ A[i] (menor na raiz).
- Heapsort usa heap de máximo; filas de prioridade mínima usam heap de mínimo.
- **Altura** de um nó = nº de arestas do caminho descendente mais longo até uma folha; altura do heap = altura da raiz = **⌊lg n⌋ = Θ(lg n)**. As operações custam O(altura) = **O(lg n)**.

### Exercícios 6.1
- **6.1-1**: heap de altura h tem no mínimo **2^h** e no máximo **2^(h+1) − 1** elementos.
- **6.1-2**: logo, altura = ⌊lg n⌋.
- **6.1-3**: em qualquer subárvore de um heap de máximo, a raiz da subárvore é o maior valor dela (transitividade da propriedade).
- **6.1-4**: o **menor** elemento (todos distintos) está em uma **folha**.
- **6.1-5**: arranjo em ordem crescente **é** heap de mínimo.
- **6.1-6**: ⟨23, 17, 14, 6, 13, 10, 1, 5, 7, 12⟩ **não** é heap de máximo: o nó 4 (valor 6) tem filho 7 (posição 9).
- **6.1-7**: as folhas são os índices ⌊n/2⌋+1, ..., n.

## 6.2 MAX-HEAPIFY (manutenção) [FOLHA]
- Pré-condição: as subárvores de LEFT(i) e RIGHT(i) já são heaps de máximo; só A[i] pode estar errado.
- Faz A[i] **"flutuar para baixo"**: acha o maior entre A[i], A[esq], A[dir]; se não for A[i], troca e chama recursivamente no filho trocado.
```
MAX-HEAPIFY(A, i)
1  l = LEFT(i);  r = RIGHT(i)
2  if l ≤ A.tamanho-do-heap and A[l] > A[i]  then maior = l  else maior = i
3  if r ≤ A.tamanho-do-heap and A[r] > A[maior]  then maior = r
4  if maior ≠ i
5      trocar A[i] com A[maior]
6      MAX-HEAPIFY(A, maior)
```
- **Tempo**: cada subárvore de um filho tem no máximo **2n/3** nós (pior caso: último nível exatamente meio cheio) → **T(n) ≤ T(2n/3) + Θ(1) = O(lg n)** pelo **caso 2 do teorema mestre** (a=1, b=3/2 — é o exercício 2 do slide da Atividade 02!). Em termos de altura: **O(h)**.
- **6.2-3**: se A[i] já é maior que os filhos, não faz nada. **6.2-4**: se i > tamanho/2, i é folha → não faz nada. **6.2-6**: pior caso Ω(lg n) (o valor desce da raiz até uma folha).
- Versão iterativa (6.2-5): trocar a recursão por um laço que atualiza i = maior.

## 6.3 BUILD-MAX-HEAP [FOLHA]
- Aplica MAX-HEAPIFY **de baixo para cima** nos nós não-folha (as folhas já são heaps de 1 elemento):
```
BUILD-MAX-HEAP(A)
1 A.tamanho-do-heap = A.comprimento
2 for i = ⌊A.comprimento/2⌋ downto 1
3     MAX-HEAPIFY(A, i)
```
- **Invariante**: no início de cada iteração, cada nó i+1, i+2, ..., n é raiz de um heap de máximo.
  - Inicialização: i = ⌊n/2⌋ → nós ⌊n/2⌋+1..n são folhas (heaps triviais).
  - Manutenção: os filhos de i têm índice maior que i → já são heaps → pré-condição do MAX-HEAPIFY vale.
  - Término: i = 0 → o nó 1 é raiz de um heap de máximo.
- **6.3-2**: o laço precisa ser **decrescente** (n/2 → 1) para que, ao chamar MAX-HEAPIFY em i, os filhos já sejam heaps.
- **Custo** (a pegadinha da sua anotação de 08/10):
  - Limite simples: n/2 chamadas × O(lg n) = **O(n lg n)** → correto, mas **não justo**.
  - Limite justo: a maioria dos nós está perto das folhas. Há no máximo **⌈n/2^(h+1)⌉ nós de altura h**, e MAX-HEAPIFY custa O(h) neles:
    Σ_{h=0}^{⌊lg n⌋} ⌈n/2^(h+1)⌉ · O(h) = O(n · Σ h/2^h) = O(n · 2) = **O(n)**  (usando Σ h/2^h = 2).
  - Conclusão: **BUILD-MAX-HEAP é O(n) (tempo linear)**. [FOLHA]
- BUILD-MIN-HEAP é igual, trocando por MIN-HEAPIFY; também linear.

### Exemplo resolvido (Exercício 6.3-1): BUILD-MAX-HEAP em A = ⟨5, 3, 17, 10, 84, 19, 6, 22, 9⟩
(n = 9, base 1, começa em i = ⌊9/2⌋ = 4)
- i = 4 (valor 10, filhos 22 e 9) → troca com 22: ⟨5, 3, 17, **22**, 84, 19, 6, **10**, 9⟩
- i = 3 (17, filhos 19 e 6) → troca com 19: ⟨5, 3, **19**, 22, 84, **17**, 6, 10, 9⟩
- i = 2 (3, filhos 22 e 84) → troca com 84; posição 5 é folha: ⟨5, **84**, 19, 22, **3**, 17, 6, 10, 9⟩
- i = 1 (5, filhos 84 e 19) → troca com 84 → desce para posição 2 (filhos 22 e 3) → troca com 22 → desce para posição 4 (filhos 10 e 9) → troca com 10:
- **Resultado: ⟨84, 22, 19, 10, 3, 17, 6, 5, 9⟩**

## 6.4 HEAPSORT [FOLHA]
```
HEAPSORT(A)
1 BUILD-MAX-HEAP(A)
2 for i = A.comprimento downto 2
3     trocar A[1] com A[i]              // o máximo vai para a posição final
4     A.tamanho-do-heap = A.tamanho-do-heap − 1
5     MAX-HEAPIFY(A, 1)
```
- O arranjo fica dividido em **parte heap** (A[1..i]) e **parte ordenada** (A[i+1..n]) → não precisa de estrutura extra (**in place**).
- **Invariante (6.4-2)**: no início de cada iteração, A[1..i] é heap de máximo com os i menores elementos e A[i+1..n] tem os n−i maiores, ordenados.
- **Tempo**: BUILD O(n) + (n−1) × MAX-HEAPIFY O(lg n) = **O(n lg n)**. Pior caso **Ω(n lg n)** (6.4-4); com elementos distintos, **melhor caso também Ω(n lg n)** (6.4-5) → **Θ(n lg n) sempre**.
- **6.4-3**: já ordenado crescente ou decrescente → ainda **Θ(n lg n)**.
- **Não é estável**. Na prática um bom quicksort costuma ser mais rápido.
- Slide: "pagamos O(lg n) por cada uma das n retiradas do maior → O(n lg n)".

## 6.5 Filas de prioridades [FOLHA]
- Mantém um conjunto S de elementos com **chave**. Fila de prioridade **máxima**: INSERT, MAXIMUM, EXTRACT-MAX, INCREASE-KEY. **Mínima**: INSERT, MINIMUM, EXTRACT-MIN, DECREASE-KEY.
- Aplicações: escalonar tarefas (máxima); simulação orientada a eventos (mínima); Dijkstra e Prim (mínima com DECREASE-KEY, caps. 23 e 24).
- Implementação com heap de máximo:

| Operação | Como | Tempo |
|---|---|---|
| HEAP-MAXIMUM | devolve A[1] | **Θ(1)** |
| HEAP-EXTRACT-MAX | guarda A[1]; A[1] = A[tamanho]; tamanho−−; MAX-HEAPIFY(A, 1) (erro se vazio: underflow) | **O(lg n)** |
| HEAP-INCREASE-KEY(A, i, k) | erro se k < A[i]; A[i] = k; **sobe** trocando com o pai enquanto A[PARENT(i)] < A[i] | **O(lg n)** |
| MAX-HEAP-INSERT(A, k) | tamanho++; nova folha com **−∞**; HEAP-INCREASE-KEY até k | **O(lg n)** |

- **6.5-4**: usa −∞ para que a pré-condição do INCREASE-KEY (nova chave ≥ atual) seja sempre satisfeita.
- **6.5-7**: fila FIFO com fila de prioridade = prioridade dada por um contador (mínima com contador crescente); pilha = máxima com contador crescente.
- **6.5-8**: HEAP-DELETE(A, i) em O(lg n): troca A[i] pelo último, diminui o tamanho e conserta subindo (increase-key) ou descendo (heapify).
- **6.5-9**: intercalar **k listas ordenadas** (n elementos no total) em **O(n lg k)** com um heap de mínimo de k elementos (um por lista).

### Comparação da sua anotação (08/10): fila (lista ordenada) × heap [FOLHA]
| Operação | Lista ordenada | Heap |
|---|---|---|
| max | O(1) | O(1) |
| extract-max | O(1) | O(lg n) |
| increase-key | O(n) | O(lg n) |
| insert | O(n) | O(lg n) |
→ Com heap, **toda operação custa no máximo O(lg n)** ("tirar e colocar custa lg n").

## Problemas do capítulo
- **6-1** Construir heap com n inserções (BUILD-MAX-HEAP'): pode gerar **heap diferente** do BUILD-MAX-HEAP e custa **Θ(n lg n)** no pior caso (contra O(n)).
- **6-2** Heap **d-ário**: filhos de i em d(i−1)+2 .. di+1 (base 1); altura **Θ(log_d n)**; EXTRACT-MAX **O(d log_d n)** (compara d filhos por nível); INSERT e INCREASE-KEY **O(log_d n)**.
- **6-3** Quadro de Young (matriz com linhas e colunas ordenadas): EXTRACT-MIN e INSERT em O(m + n); busca em O(m + n); ordena n² números em O(n³).

---

## Resumo de complexidades (Atividade 05) [FOLHA]
| Operação | Tempo |
|---|---|
| MAX-HEAPIFY | O(lg n) (O(h) num nó de altura h) |
| BUILD-MAX-HEAP | **O(n)** (parece O(n lg n)) |
| HEAPSORT | Θ(n lg n), in place, não estável |
| MAXIMUM | Θ(1) |
| EXTRACT-MAX / INCREASE-KEY / INSERT / DELETE | O(lg n) |
| Construir com n inserções | Θ(n lg n) |
| Intercalar k listas | O(n lg k) |
