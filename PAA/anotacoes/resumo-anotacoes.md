# PAA — Resumo das anotações pessoais (anotacoes-paa.pdf)

Anotações manuscritas, 18 páginas, aulas de 13/08 a 15/10/2026. "Sor" = professor (Yuri).

## 1. Avaliação e formato da prova (13/08)
- Média: **20% atividades + 30% P1 + 50% P2**.
- Conceitos: 7 → C, 8 → B, 9+ → A.
- Formato provável de **todas** as questões (anotado em vermelho):
  - Dado um algoritmo: **justifique a corretude**, **diga a complexidade e por quê**.
  - Variante: "dê uma complexidade X; se não conseguir, de O(n²) para O(n² lg n)" (anotação incompleta; parece ser pedir para melhorar/justificar uma cota de complexidade).
- Convenção: ln = log_e, lg = log_2.

## 2. Notação assintótica (20/08)
- Três técnicas de projeto "top": divisão e conquista, programação dinâmica, guloso.
- Exercício feito em aula: f(n) = n lg n + 5n + 7
  - O(n²) ✓, O(n lg n) ✓, O(n) ✗
  - Ω(n²) ✗, Ω(n lg n) ✓, Ω(n) ✓
  - Como O e Ω coincidem → **Θ(n lg n)**.
- o (little-o): limite superior estrito (cresce estritamente mais devagar). ω: limite inferior estrito (cresce estritamente mais rápido). Se f = o(g) então f = O(g); se f = ω(g) então f = Ω(g).
- Ordem das funções: 1 < lg lg n < lg n < √n < n < n lg n < n² < n² lg n < n³ < n^c < 2^n < n!
  - lg^(2) n (= lg lg n, logaritmo iterado) ≠ lg² n (= (lg n)²).
  - n! ultrapassa 2^n a partir de certo ponto.
- C* ("C exato") = valor da melhor resposta (ótimo) de um problema.

## 3. Recursão e teorema mestre (20/08 e 27/08)
- Slide 28/32 (S02) é "top": árvore de recursão do mergesort → n lg n.
- Fórmula da somatória: Σk = n(n+1)/2.
- **Exercícios do slide 30/32 resolvidos em aula**, com a resposta final:
  1. T(n) = 9T(n/3) + n → a=9, b=3, n^(log_3 9) = n² > n → **caso 1 → Θ(n²)**
  2. T(n) = T(2n/3) + 1 → a=1, b=3/2, n^0 = 1 = f(n) → **caso 2 → Θ(lg n)**
  3. T(n) = 3T(n/4) + n lg n → n^(log_4 3) ≈ n^0,79 < n lg n → **caso 3 → Θ(n lg n)** (regularidade: 3·(n/4)lg(n/4) ≤ (3/4)·n lg n ✓)
  4. T(n) = 2T(n/2) + n lg n → n^(log_2 2) = n, f = n·lg¹n → **caso 2 com k=1 → Θ(n lg² n)**
- Regra mnemônica anotada: caso 1 = parte recursiva domina; caso 2 = "tudo igual"; caso 3 = f(n) domina.
- O professor reforçou o teorema mestre em aula (27/08): T(n) = aT(n/b) + f(n), a ≥ 1, b > 1.

## 4. Quicksort (27/08, slide S03)
- Partição perfeita: T(n) = 2T(n/2) + O(n).
- Caso esperado "desbalanceado": T(n) = T(n/x) + T(n/y) + O(n), com x e y tamanhos diferentes; ainda O(n lg n).

## 5. Estruturas de dados em C (10/09 e 24/09)
- Tabela inserção/remoção: lista (qualquer posição), pilha (topo: push/pop), fila (insere no fim/enqueue, remove no início/dequeue), deque (início e fim).
- Implementações viáveis: pilha (sequencial ✓, simplesmente encadeada ✓, duplamente ✗ não faz sentido); fila (sequencial, circular, encadeada só simples); lista (sequencial ✓, encadeada simples e dupla ✓).
- Funções a ter atenção: **insert, remove, destroy, size, is_empty**.
- Revisão de C: & (endereço), * (desreferência), struct, declarar × definir.
- Código implementado: pilha sequencial (versão própria e versão do professor), fila simplesmente encadeada, fila genérica circular (void* + memcpy), deque circular com array, lista duplamente encadeada genérica.
- Complexidade anotada: queue_size percorrendo nós = O(n) × guardando campo size = O(1); destroy = O(n); init = O(1).

### Possíveis erros no código das anotações (conferir antes de estudar por ele)
- Enqueue da fila encadeada: `malloc(sizeof(queue_t))` deveria ser `sizeof(node_queue_t)`; `if (q->rear = null)` deveria ser `==`.
- Dequeue: `if (n->next = null)` deveria ser `==` (ou testar `q->front == NULL`).
- Fila circular: o endereço de destino deveria ser `(char*)q->data + q->rear * q->data_size`.
- Lista dupla: em insertFront, `n->front = l->head` deveria ser `n->next`; em insert_back, `l->tail->head = n` deveria ser `l->tail->next = n`.
- Pilha "minha": `pop` declarado `void` mas retorna valor (deveria ser `int`).
- Deque: inserirFim/inserirIni não testam se está cheio; removerIni não lê o valor removido.

## 6. Heap e filas de prioridade (08/10)
- **Provável questão de prova: diferenças entre mergesort e quicksort nas divisões e junções.**
  - Mergesort: divisão trivial (meio), trabalho na **junção** (merge Θ(n)); sempre Θ(n lg n); usa memória extra; estável.
  - Quicksort: trabalho na **divisão** (partition Θ(n)), junção trivial; pior caso Θ(n²), esperado Θ(n lg n); in place.
- Em filas de prioridade, tirar e colocar custa lg n.
- Comparativo anotado (fila = lista ordenada × heap):

| Operação | Fila (lista ordenada) | Heap |
|---|---|---|
| max | O(1) | O(1) |
| extract_max | O(1) | O(lg n) |
| increase_key | O(n) | O(lg n) |
| insert | O(n) | O(lg n) |

- Heap como árvore: altura = lg n níveis; array [A,B,C,D,E,F] → A raiz, B e C filhos, etc.
- **build_max_heap parece O(n lg n), mas na verdade é O(n)** (análise mais "profunda": a maioria dos nós está perto das folhas).

## 7. Ordenação linear (15/10)
- Θ(n lg n) é o limite inferior (pior caso) de qualquer ordenação por comparação.
- Counting sort (A, B, k): n = número de elementos, k = maior valor.
  - Zera C[0..k]: O(k); conta ocorrências: O(n); soma acumulada (C[i] = nº de elementos ≤ i): O(k); percorre A de trás para frente colocando em B: O(n) — de trás para frente garante estabilidade.
  - Total: **O(n + k)**. Exemplo feito: A = [2,5,3,0,2,3,0,3].
- Bucket sort: n baldes (listas), distribui, ordena cada balde por inserção, concatena. **Caso médio O(n)**. (No slide, E[n_i²] = 2 − 1/n por balde.)
- Radix sort não aparece nas anotações (só nos slides).
