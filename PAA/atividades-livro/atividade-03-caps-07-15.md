# Atividade 03 — Cormen, Capítulos 7 (Quicksort) e 15 (Programação Dinâmica)

Material relacionado: slide **S03** (Quicksort D&C, Fibonacci FB × PD, Moeda FB × Guloso × PD) e anotações de 27/08 e 08/10.
Legenda: **[FOLHA]** = candidato para a folha A4 da prova (consolidar no fim).

---

## Capítulo 7 — Quicksort

### Ideia (divisão e conquista)
- **Dividir**: PARTITION reorganiza A[p..r] em A[p..q−1] ≤ A[q] < A[q+1..r] e devolve q.
- **Conquistar**: ordena as duas partes recursivamente.
- **Combinar**: nada a fazer (já está ordenado).
- Ordena **no lugar** (in place); **não é estável**. Constantes pequenas → muito usado na prática.

```
QUICKSORT(A, p, r)
1 if p < r
2     q = PARTITION(A, p, r)
3     QUICKSORT(A, p, q-1)
4     QUICKSORT(A, q+1, r)

PARTITION(A, p, r)          // Lomuto (livro e slide): pivô = último
1 x = A[r]
2 i = p - 1
3 for j = p to r - 1
4     if A[j] <= x
5         i = i + 1
6         trocar A[i] com A[j]
7 trocar A[i+1] com A[r]
8 return i + 1
```
Obs.: o código em C do slide usa `v[j] < pivot` (estrito) e `i = p`; é a mesma ideia.

### Invariante do PARTITION (corretude) [FOLHA]
No início de cada iteração do for, para todo índice k:
1. p ≤ k ≤ i → A[k] ≤ x
2. i+1 ≤ k ≤ j−1 → A[k] > x
3. k = r → A[k] = x
(A[j..r−1] ainda não foi examinado.)
- **Inicialização**: i = p−1, j = p → regiões 1 e 2 vazias; linha 1 garante a 3.
- **Manutenção**: se A[j] > x, só incrementa j; se A[j] ≤ x, incrementa i, troca A[i]↔A[j] e incrementa j.
- **Término**: j = r → todo elemento está em uma das 3 regiões; a troca final coloca o pivô entre elas.
- Custo do PARTITION: **Θ(n)** (cada iteração Θ(1), n−1 iterações).

### Desempenho [FOLHA]
| Situação | Recorrência | Resultado |
|---|---|---|
| Pior caso (partição n−1 e 0 em todo nível) | T(n) = T(n−1) + Θ(n) | **Θ(n²)** |
| Melhor caso (metades) | T(n) = 2T(n/2) + Θ(n) | **Θ(n lg n)** (mestre caso 2) |
| Divisão 9:1 (ou 99:1, qualquer proporção constante) | T(n) = T(9n/10) + T(n/10) + cn | **O(n lg n)** |
| Caso médio / esperado (aleatorizado) | mistura de partições boas e ruins | **Θ(n lg n)** |

- Pior caso acontece com entrada **já ordenada** (crescente ou decrescente) e com **todos os elementos iguais** — justamente onde a inserção é O(n).
- Divisão 9:1: árvore com custo ≤ cn por nível; ramo mais curto log₁₀ n, mais longo log_{10/9} n = Θ(lg n) → O(n lg n).
- Intuição do caso médio: uma partição ruim (n−1 e 0) seguida de uma boa custa Θ(n) + Θ(n−1) = Θ(n) e produz o mesmo que uma partição boa → a ruim é "absorvida".
- ~80% das partições são mais equilibradas que 9:1 (Ex. 7.2-6: probabilidade ≈ 1 − 2α de ser melhor que α : 1−α).

### Quicksort aleatorizado (7.3)
- **Amostragem aleatória**: troca A[r] por um elemento aleatório de A[p..r] antes de particionar → todo elemento tem chance igual de ser pivô.
- Nenhuma entrada específica força o pior caso (só a "sorte"). Muitos o consideram o algoritmo de ordenação preferido para entradas grandes.

### Análise rigorosa (7.4)
- **Pior caso**: T(n) = max_{0≤q≤n−1} (T(q) + T(n−q−1)) + Θ(n). Chute T(n) ≤ cn²; q² + (n−q−1)² é máximo nas pontas (q = 0 ou n−1) → ≤ (n−1)² → T(n) ≤ cn² − c(2n−1) + Θ(n) ≤ cn² → **O(n²)**, e como existe entrada que custa Ω(n²) → **Θ(n²)**.
- **Tempo esperado** (por número de comparações X):
  - Tempo = O(n + X) (no máximo n chamadas a PARTITION).
  - Renomeie os elementos em ordem: z1 < z2 < ... < zn; Zij = {zi, ..., zj}.
  - Cada par é comparado **no máximo uma vez** (só se compara com o pivô, e o pivô sai das próximas chamadas).
  - zi e zj são comparados ⇔ o **primeiro pivô escolhido em Zij é zi ou zj** → Pr = **2/(j − i + 1)**.
  - E[X] = Σᵢ Σⱼ 2/(j−i+1) < Σᵢ Σₖ 2/k = Σᵢ O(lg n) = **O(n lg n)** (série harmônica).
  - Com o melhor caso Ω(n lg n) → esperado **Θ(n lg n)**.

### Variações e exercícios importantes
- **7.1-2**: todos iguais → PARTITION retorna q = r (pior caso, Θ(n²) — Ex. 7.2-2).
- **7.2-3**: ordem decrescente → Θ(n²).
- **7.2-4**: entrada quase ordenada (extrato de cheques) → **inserção** ganha do quicksort.
- **7.3-2**: chamadas a RANDOM: Θ(n) no pior e no melhor caso.
- **7.4-5**: parar o quicksort em subarranjos < k e terminar com inserção → O(nk + n lg(n/k)).
- **Problema 7-1 (Hoare)**: partição original de Hoare usa A[p] como pivô e dois índices que se cruzam; o pivô fica dentro de uma das partes; retorna j com p ≤ j < r.
- **Problema 7-2**: muitos elementos iguais → partição em 3 (menores, iguais, maiores) e recursão só nas partes de elementos diferentes.
- **Problema 7-4 (recursão de cauda)**: profundidade de pilha pode ser Θ(n); recursando sempre na **parte menor** fica **Θ(lg n)**.
- **Problema 7-5 (mediana de 3)**: pivô = mediana de 3 elementos aleatórios → só melhora o fator constante.

### Mergesort × Quicksort (anotação 08/10: "possível de ser cobrado") [FOLHA]
| | Mergesort | Quicksort |
|---|---|---|
| Onde está o trabalho | na **combinação** (merge Θ(n)) | na **divisão** (partition Θ(n)) |
| Divisão | trivial (meio), Θ(1) | partition Θ(n) |
| Combinação | merge Θ(n) | nada |
| Partes | sempre iguais (n/2) | dependem do pivô |
| Pior caso | Θ(n lg n) | Θ(n²) |
| Esperado | Θ(n lg n) | Θ(n lg n), constante menor |
| Memória | Θ(n) extra | in place (pilha O(lg n) esperado) |
| Estável | sim | não |

---

## Capítulo 15 — Programação Dinâmica (PD)

### Ideia geral [FOLHA]
- Como D&C, combina soluções de subproblemas, mas usada quando os **subproblemas se sobrepõem** (compartilham subsubproblemas). D&C recalcularia; PD resolve **cada subproblema uma vez** e guarda numa **tabela**. ("Programação" = método tabular.)
- Usada em **problemas de otimização** (achar *uma* solução ótima, mín. ou máx.).
- **4 etapas**:
  1. Caracterizar a estrutura de uma solução ótima.
  2. Definir **recursivamente** o valor de uma solução ótima.
  3. Calcular o valor ótimo (normalmente de baixo para cima).
  4. Construir uma solução ótima a partir das informações calculadas (guardar as escolhas).
- **Dois ingredientes** para PD funcionar:
  1. **Subestrutura ótima**: solução ótima contém soluções ótimas de subproblemas (prova por **"recortar e colar"**: se a subsolução não fosse ótima, troca-se por uma melhor e o todo melhora → contradição).
  2. **Subproblemas sobrepostos**: a recursão revisita os mesmos subproblemas; nº de subproblemas distintos é polinomial.
- **Duas implementações** (mesmo tempo assintótico):
  - **De cima para baixo com memoização**: recursão natural + tabela; antes de calcular, verifica se já está salvo. Vantagem: só resolve os subproblemas necessários.
  - **De baixo para cima**: resolve os subproblemas em ordem crescente de tamanho. Vantagem: constante menor (sem custo de recursão).
- PD = **troca tempo por memória**: exponencial → polinomial.
- **Tempo de PD ≈ (nº de subproblemas) × (nº de escolhas por subproblema)**. [FOLHA]
- **Grafo de subproblemas**: um vértice por subproblema, aresta x → y se x depende de y. Bottom-up = ordem topológica reversa; memoização = busca em profundidade. Tempo ≈ linear em vértices + arestas.

### 15.1 Corte de hastes
- Haste de tamanho n, preço pᵢ para pedaço de tamanho i; maximizar receita rₙ. 2^(n−1) modos de cortar.
- Tabela do livro: i = 1..10 → p = 1, 5, 8, 9, 10, 17, 17, 20, 24, 30. Ótimos: r1=1, r2=5, r3=8, r4=10 (2+2), r5=13 (2+3), r6=17, r7=18 (1+6), r8=22 (2+6), r9=25 (3+6), r10=30.
- **Recorrência** [FOLHA]: **rₙ = max_{1≤i≤n} (pᵢ + r_{n−i})**, r₀ = 0 (primeiro pedaço i, resto cortado otimamente).
- Recursão ingênua CUT-ROD: T(n) = 1 + Σ_{j=0}^{n−1} T(j) = **2ⁿ** → exponencial (dobra a cada +1 em n).
- Com PD (memoizado ou bottom-up): **Θ(n²)** (n subproblemas × até n escolhas).
- Para reconstruir: guardar s[j] = tamanho do primeiro pedaço ótimo.
- **15.1-2**: guloso por densidade pᵢ/i **não** é ótimo (contraexemplo: p1=1, p2=5, p3=8, p4=9 com n=4: densidade máxima é 3 (8/3), guloso faz 3+1 = 9, ótimo 2+2 = 10).
- **15.1-5**: Fibonacci por PD em O(n); grafo com n+1 vértices e 2n−2 arestas.

### 15.2 Multiplicação de cadeias de matrizes
- Matriz Aᵢ tem dimensão p_{i−1} × pᵢ. Multiplicar p×q por q×r custa **pqr** multiplicações escalares.
- Exemplo: 10×100, 100×5, 5×50 → ((A1A2)A3) = 5.000 + 2.500 = **7.500**; (A1(A2A3)) = 25.000 + 50.000 = **75.000** (10× pior).
- Objetivo: escolher a **parentização** que minimiza o custo (não multiplica de fato).
- Nº de parentizações P(n) = Σ P(k)P(n−k) → números de Catalan, Ω(4ⁿ/n^{3/2}) → força bruta exponencial (Ω(2ⁿ)).
- **Recorrência** [FOLHA]: m[i,i] = 0; **m[i,j] = min_{i≤k<j} { m[i,k] + m[k+1,j] + p_{i−1}·p_k·p_j }**. s[i,j] = k que deu o mínimo.
- Θ(n²) subproblemas × até n escolhas → **Θ(n³) tempo, Θ(n²) espaço**. Preenche por comprimento crescente da cadeia (l = 2, ..., n).
- Exemplo do livro (6 matrizes 30×35, 35×15, 15×5, 5×10, 10×20, 20×25): m[1,6] = 15.125, parentização ((A1(A2A3))((A4A5)A6)).
- Recursão sem memoização: T(n) ≥ 2^(n−1) → **Ω(2ⁿ)**. Memoizada: O(n³).
- **15.3-4**: guloso "escolher k que minimiza p_{i−1}p_k p_j" não é ótimo.

### 15.3 Elementos de PD (sutilezas)
- **Caminho mais curto não ponderado**: tem subestrutura ótima (subcaminhos de caminho mínimo são mínimos).
- **Caminho simples mais longo**: **não** tem subestrutura ótima — subproblemas **não independentes** (usam os mesmos vértices); é NP-completo.
- Subproblemas independentes = a solução de um não afeta (não consome recursos de) outro.
- Merge-sort **não** se beneficia de memoização: seus subproblemas não se repetem (15.3-2).
- PD × **guloso**: PD resolve os subproblemas e depois escolhe; guloso faz a escolha que parece melhor **antes** e resolve só o subproblema restante.

### 15.4 Subsequência comum mais longa (LCS)
- Subsequência: elementos na mesma ordem, não necessariamente consecutivos. Ex.: X = ⟨A,B,C,B,D,A,B⟩, Y = ⟨B,D,C,A,B,A⟩ → LCS de tamanho 4: ⟨B,C,B,A⟩ (ou ⟨B,D,A,B⟩).
- Força bruta: 2^m subsequências de X → exponencial.
- **Teorema 15.1 (subestrutura ótima)**: com Z = LCS de X e Y:
  1. xₘ = yₙ → zₖ = xₘ e Zₖ₋₁ é LCS de Xₘ₋₁ e Yₙ₋₁;
  2. xₘ ≠ yₙ e zₖ ≠ xₘ → Z é LCS de Xₘ₋₁ e Y;
  3. xₘ ≠ yₙ e zₖ ≠ yₙ → Z é LCS de X e Yₙ₋₁.
- **Recorrência** [FOLHA]:
  - c[i,j] = 0, se i = 0 ou j = 0
  - c[i,j] = c[i−1,j−1] + 1, se xᵢ = yⱼ
  - c[i,j] = max(c[i,j−1], c[i−1,j]), se xᵢ ≠ yⱼ
- Tabela b guarda setas (↖ diagonal = elemento da LCS, ↑, ←). **Θ(mn)** tempo e espaço; reconstrução **O(m+n)**.
- Melhorias: dá para eliminar a tabela b; para só o **comprimento**, bastam 2 linhas (ou min(m,n) + O(1)).
- **15.4-5**: maior subsequência crescente em O(n²) (via LCS com a versão ordenada ou PD direta); **15.4-6**: em O(n lg n).

### 15.5 Árvores de busca binária ótimas
- Chaves k1 < ... < kn com probabilidades pᵢ e chaves fictícias d0..dn (buscas sem sucesso) com probabilidades qᵢ; Σp + Σq = 1.
- Custo esperado = Σ (prof(kᵢ)+1)·pᵢ + Σ (prof(dᵢ)+1)·qᵢ.
- Árvore ótima **não** é necessariamente a de menor altura nem a que põe a chave mais provável na raiz (exemplo: 2,75 com k2 na raiz; com k5 na raiz o melhor é 2,85).
- Subárvore ótima de árvore ótima é ótima (recortar e colar).
- **Recorrência**: e[i, i−1] = q_{i−1}; **e[i,j] = min_{i≤r≤j} { e[i,r−1] + e[r+1,j] + w(i,j) }**, com w(i,j) = Σ_{l=i}^{j} p_l + Σ_{l=i−1}^{j} q_l (w[i,j] = w[i,j−1] + pⱼ + qⱼ).
- Tabelas e, w, raiz → **Θ(n³)** (Knuth: dá para Θ(n²)).

### Problemas do fim do capítulo (aplicações de PD, só para conhecer)
Caminho mais longo em DAG; subsequência palíndromo mais longa; caixeiro-viajante bitônico; impressão elegante; **distância de edição**; planejamento de festa (árvore); Viterbi; seam carving; quebra de cadeia; planejamento de estoque; contratação de jogadores.

---

## Slide S03 + anotações

### Fibonacci (slide)
- Força bruta recursiva: fibo(n) = fibo(n−1) + fibo(n−2) → recalcula tudo → **exponencial** (~Θ(φⁿ)); fibo(40) levou ~38 s.
- PD com memoização (dicionário `mem`): cada valor calculado uma vez → **Θ(n)**; fibo(40) em ~27 ms, fibo(999) instantâneo.
- (Bottom-up com só 2 variáveis: Θ(n) tempo e Θ(1) espaço.)

### Problema da moeda / troco (slide) [FOLHA]
- Menor número de moedas que somam um valor V, com n tipos de moeda.
- **Força bruta**: testa todas as moedas em cada passo → ótimo, mas **exponencial** (valor 50, {6,4,1}: 9 moedas em 1,78 s).
- **Guloso**: sempre a maior moeda ≤ restante → rápido, **só é ótimo em sistemas canônicos** (100, 50, 25, 10, 5, 1). Falha em {6, 4, 1} para 8 (guloso 6+1+1 = 3; ótimo 4+4 = 2) e no sistema inglês pré-1971 (48: guloso 30+12+6, ótimo 24+24). Valor 50 em {6,4,1}: guloso dá 10 (errado).
- **PD**: dp[v] = min_{moeda c ≤ v} (dp[v − c] + 1), dp[0] = 0 → ótimo e rápido: **O(V·n)** (V subproblemas × n escolhas). Valor 50 em {6,4,1}: 9 em 0,002 s.

### Anotação 27/08 (quicksort)
- Partição "perfeita": T(n) = 2T(n/2) + O(n). Caso "desbalanceado": T(n) = T(n/x) + T(n/y) + O(n), com x e y tamanhos diferentes → continua O(n lg n) se a proporção for constante.

---

## Resumo de complexidades (Atividade 03) [FOLHA]
| Algoritmo / problema | Tempo |
|---|---|
| PARTITION | Θ(n) |
| Quicksort pior caso | Θ(n²) |
| Quicksort melhor / esperado | Θ(n lg n) |
| Fibonacci recursivo / PD | exponencial / Θ(n) |
| Moeda FB / guloso / PD | exponencial / rápido, O(n + nº de moedas usadas) / O(V·n) |
| Corte de hastes ingênuo / PD | Θ(2ⁿ) / Θ(n²) |
| Cadeia de matrizes recursivo / PD | Ω(2ⁿ) / Θ(n³) tempo, Θ(n²) espaço |
| LCS | Θ(mn) (reconstrução O(m+n)) |
| BST ótima | Θ(n³) |
