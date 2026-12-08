# Atividade 06 — Cormen, Capítulo 8 (Ordenação em tempo linear)

Relacionado: slide **S05** (ordenação linear) e anotação de **15/10** (counting sort com exemplo, bucket sort).
Legenda: **[FOLHA]** = candidato para a folha A4 da prova.

---

## Ideia do capítulo
- Merge, heap e quick são **ordenações por comparação**: só descobrem a ordem comparando pares (aᵢ ≤ aⱼ).
- **8.1** prova que **qualquer** ordenação por comparação gasta **Ω(n lg n)** comparações no pior caso.
- **8.2–8.4**: counting, radix e bucket sort rodam em **tempo linear** porque **não comparam** — usam os valores (índices, dígitos, distribuição). O limite Ω(n lg n) não vale para eles.

## 8.1 Limite inferior Ω(n lg n) [FOLHA]
- **Árvore de decisão**: árvore binária cheia em que cada nó interno é uma comparação i:j (esquerda se aᵢ ≤ aⱼ, direita se aᵢ > aⱼ) e cada folha é uma permutação (a ordem final). Ignora o resto (movimentos, controle).
- Executar o algoritmo = descer da raiz até uma folha. **Nº de comparações no pior caso = altura h da árvore.**
- Algoritmo correto precisa ter as **n! permutações** como folhas alcançáveis.
- **Prova (Teorema 8.1)**: árvore binária de altura h tem no máximo 2^h folhas → **n! ≤ l ≤ 2^h** → **h ≥ lg(n!) = Ω(n lg n)** (pois lg(n!) = Θ(n lg n), Stirling).
- **Corolário 8.2**: **heapsort e mergesort são assintoticamente ótimos** entre as ordenações por comparação.
- Correção da sua anotação: Θ(n lg n) é o **limite inferior do pior caso (e do caso médio)** de ordenação por comparação — não do "melhor caso" (inserção, por exemplo, tem melhor caso Θ(n)).
- **8.1-1**: menor profundidade possível de uma folha = **n − 1** (precisa de pelo menos n−1 comparações para confirmar que já está ordenado).
- **8.1-3**: não existe ordenação por comparação linear nem para metade, nem para 1/n, nem para 1/2ⁿ das entradas (ainda daria altura Ω(n lg n)).
- **8.1-4**: n/k blocos de k elementos → limite Ω(n lg k).

## 8.2 Counting sort (ordenação por contagem) [FOLHA]
- Supõe entradas **inteiras de 0 a k**. Para cada x, conta quantos são ≤ x e coloca x direto na posição final.
- Arranjos: A[1..n] entrada, **B[1..n] saída**, **C[0..k]** contadores.
```
COUNTING-SORT(A, B, k)
1  seja C[0..k] novo arranjo
2  for i = 0 to k:            C[i] = 0                    // Θ(k)
4  for j = 1 to A.comprimento: C[A[j]] = C[A[j]] + 1      // Θ(n)  → C[i] = nº de elementos iguais a i
7  for i = 1 to k:            C[i] = C[i] + C[i−1]        // Θ(k)  → C[i] = nº de elementos ≤ i
10 for j = A.comprimento downto 1:                         // Θ(n)
11     B[C[A[j]]] = A[j]
12     C[A[j]] = C[A[j]] − 1
```
- **Tempo Θ(n + k)**; usado quando **k = O(n)** → **Θ(n)**. Não é in place (usa B e C).
- **Estável**: elementos iguais saem na mesma ordem relativa da entrada — por isso o último laço vai **de trás para frente** (downto). Estabilidade é essencial para o radix sort.
- **8.2-3**: se o último laço fosse de 1 até n, ainda ordena, mas **deixa de ser estável** (iguais saem invertidos).
- **8.2-4**: pré-processar em Θ(n + k) (o vetor C acumulado) e responder "quantos estão em [a..b]" em O(1): C[b] − C[a−1].

### Exemplo resolvido (anotação de 15/10 / Figura 8.2): A = ⟨2, 5, 3, 0, 2, 3, 0, 3⟩, k = 5
1. Contagem: C = [0:**2**, 1:**0**, 2:**2**, 3:**3**, 4:**0**, 5:**1**]
2. Acumulado: C = [**2, 2, 4, 7, 7, 8**]
3. De trás para frente:
   - j=8, A=3 → B[7]=3, C[3]=6
   - j=7, A=0 → B[2]=0, C[0]=1
   - j=6, A=3 → B[6]=3, C[3]=5
   - j=5, A=2 → B[4]=2, C[2]=3
   - j=4, A=0 → B[1]=0, C[0]=0
   - j=3, A=3 → B[5]=3, C[3]=4
   - j=2, A=5 → B[8]=5, C[5]=7
   - j=1, A=2 → B[3]=2, C[2]=2
4. **B = ⟨0, 0, 2, 2, 3, 3, 3, 5⟩**

## 8.3 Radix sort (ordenação digital) [FOLHA]
- Origem: máquinas de cartões perfurados (80 colunas, 12 posições).
- Intuição errada: ordenar pelo dígito **mais** significativo e recursar → gera muitas pilhas intermediárias.
- Radix sort ordena primeiro pelo dígito **menos significativo**, depois o próximo, ..., até o mais significativo, **sempre com uma ordenação estável** (normalmente o counting sort).
```
RADIX-SORT(A, d)
1 for i = 1 to d
2     use uma ordenação estável para ordenar A pelo dígito i   // dígito 1 = menos significativo
```
- **Por que precisa ser estável**: ao ordenar pelo dígito i, empates devem manter a ordem já obtida pelos dígitos menos significativos (é isso que a prova por indução usa — 8.3-3).
- Exemplo (Figura 8.3): 329, 457, 657, 839, 436, 720, 355
  - pelas unidades: 720, 355, 436, 457, 657, 329, 839
  - pelas dezenas: 720, 329, 436, 839, 355, 457, 657
  - pelas centenas: **329, 355, 436, 457, 657, 720, 839**
- **Lema 8.3**: n números de **d dígitos**, cada dígito com **k** valores → **Θ(d(n + k))**. Com d constante e k = O(n) → **linear**.
- **Lema 8.4**: n números de **b bits**, quebrados em dígitos de **r bits** (d = b/r dígitos, k = 2^r) → **Θ((b/r)(n + 2^r))**.
  - Se b < lg n: escolher r = b → Θ(n).
  - Se b ≥ lg n: escolher **r = lg n** → **Θ(bn / lg n)** (o melhor possível, a menos de constante).
  - Ex.: palavras de 32 bits = 4 dígitos de 8 bits (k = 255).
- Também serve para ordenar por várias chaves (ex.: datas: primeiro dia, depois mês, depois ano, com ordenação estável).
- Radix × quicksort: radix pode ser Θ(n) quando b = O(lg n), mas tem constantes maiores, usa menos bem o cache e (com counting sort) **não é in place**.
- **8.3-2** (estabilidade) [FOLHA]: **estáveis: inserção e merge**; **não estáveis: heapsort e quicksort**. Para tornar qualquer ordenação estável: anexar o índice original a cada elemento e usá-lo para desempate (espaço extra Θ(n)).
- **8.3-4**: ordenar n inteiros em [0, n³ − 1] em O(n): escrever em **base n** (3 dígitos, cada um com n valores) → radix com counting: Θ(3(n + n)) = **O(n)**.

## 8.4 Bucket sort (ordenação por balde) [FOLHA]
- Supõe entrada **uniforme e independente em [0, 1)**. Caso médio **O(n)**.
- Divide [0, 1) em **n baldes** de tamanho igual (B[0..n−1] de listas); o elemento A[i] vai para o balde **⌊n·A[i]⌋**; ordena cada balde com **inserção**; concatena os baldes em ordem.
```
BUCKET-SORT(A)
n = A.comprimento;  B[0..n−1] listas vazias
for i = 1 to n:   inserir A[i] na lista B[⌊n·A[i]⌋]
for i = 0 to n−1: ordenar B[i] com insertion sort
concatenar B[0], B[1], ..., B[n−1]
```
- Corretude: se A[i] ≤ A[j], então ⌊nA[i]⌋ ≤ ⌊nA[j]⌋ → mesmo balde (a inserção ordena) ou balde anterior (a concatenação ordena).
- **Análise**: T(n) = Θ(n) + Σ O(nᵢ²), com nᵢ = nº de elementos no balde i. Esperança: **E[nᵢ²] = 2 − 1/n** (via variáveis indicadoras Xᵢⱼ com prob. 1/n) → E[T(n)] = Θ(n) + n·O(2 − 1/n) = **Θ(n)**.
- Funciona em tempo linear sempre que a soma dos quadrados dos tamanhos dos baldes for linear (não precisa ser exatamente uniforme).
- **8.4-2**: **pior caso Θ(n²)** (todos no mesmo balde → inserção quadrática). Correção: ordenar cada balde com **merge ou heapsort** → pior caso **O(n lg n)**, caso médio continua linear.
- **8.4-4**: pontos no círculo unitário ordenados pela distância: baldes com **mesma área** (anéis de raios √(i/n)), não mesma largura.

## Problemas do capítulo (só a ideia)
- **8-1**: o limite Ω(n lg n) vale também para o **caso médio** e para algoritmos **aleatorizados**.
- **8-2**: chaves 0/1: dá para ter O(n) + estável (counting), O(n) + in place (partição tipo quicksort), estável + in place (inserção), mas não as três juntas de forma simples.
- **8-3**: inteiros/cadeias de tamanho variável com n dígitos/caracteres no total → O(n).
- **8-4**: jarros de água (vermelho × azul): Θ(n²) direto; limite Ω(n lg n); algoritmo aleatorizado tipo quicksort com O(n lg n) esperado.
- **8-6**: intercalar duas listas ordenadas de n elementos exige pelo menos **2n − 1** comparações no pior caso.

---

## Tabela comparativa de ordenações (para a folha, cobre as Ativ. 02, 03, 05 e 06) [FOLHA]
| Algoritmo | Melhor | Médio | Pior | In place | Estável | Tipo |
|---|---|---|---|---|---|---|
| Inserção | Θ(n) | Θ(n²) | Θ(n²) | sim | sim | comparação |
| Seleção | Θ(n²) | Θ(n²) | Θ(n²) | sim | não | comparação |
| Bolha | Θ(n²)* | Θ(n²) | Θ(n²) | sim | sim | comparação |
| Merge | Θ(n lg n) | Θ(n lg n) | Θ(n lg n) | não (Θ(n)) | sim | comparação |
| Heap | Θ(n lg n) | Θ(n lg n) | Θ(n lg n) | sim | não | comparação |
| Quick | Θ(n lg n) | Θ(n lg n) | Θ(n²) | sim | não | comparação |
| Counting | Θ(n + k) | Θ(n + k) | Θ(n + k) | não | **sim** | não compara (inteiros 0..k) |
| Radix | Θ(d(n + k)) | Θ(d(n + k)) | Θ(d(n + k)) | não | sim | não compara (d dígitos) |
| Bucket | Θ(n) | Θ(n) | Θ(n²) | não | sim (com inserção) | não compara (uniforme [0,1)) |

\* Bolha com parada antecipada (sem trocas) tem melhor caso Θ(n).
- **Limite inferior de qualquer ordenação por comparação: Ω(n lg n)** (pior e caso médio).
