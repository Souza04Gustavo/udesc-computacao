# PAA — Recapitulação geral para a prova (29/10/2026)

Escopo: Atividades 02 a 06 → Cormen caps. 1, 2, 3, 4, 6, 7, 8, 10 (+ cap. 15 superficial) e slides S01–S05.
Fora da prova: Atividades 07–09 (caps. 11, 12, 13, 16, 22, 23, 24, 35).

Formato provável das questões (anotação 13/08): **dado um algoritmo → justificar a corretude, dar a complexidade e explicar por quê.**

---

## 1. Fundamentos (S01, caps. 1–2)
- **Problema**: relação entrada → saída correta (predicado verificável). **Instância**: uma entrada concreta.
- **Algoritmo correto**: para toda instância, termina com a saída correta.
- **Eficiência**: contar operações O(1) em função de n (independe de máquina); eficiente = polinomial.
- **Modelo RAM / word-RAM**: operações aritméticas, lógicas, bit a bit e acesso à memória em O(1).
- **Técnicas de projeto**: reduzir a problema conhecido ou projetar: **força bruta, divisão e conquista, programação dinâmica, guloso/incremental**.

### Corretude por invariante de laço
1. **Inicialização**: vale antes da 1ª iteração.
2. **Manutenção**: se vale antes de uma iteração, vale antes da próxima.
3. **Término**: ao sair do laço, o invariante + condição de parada provam o resultado.
(É indução: base + passo, mas parando no fim do laço.)

Invariantes prontos:
- **Inserção**: A[1..j−1] contém os elementos originais de A[1..j−1], ordenados.
- **Seleção**: A[1..j−1] contém os j−1 menores, ordenados.
- **Busca linear**: v não está em A[1..i−1].
- **Merge**: A[p..k−1] contém os k−p menores de L e R, ordenados; L[i] e R[j] são os menores ainda não copiados.
- **Partition (Lomuto)**: A[p..i] ≤ x; A[i+1..j−1] > x; A[r] = x.
- **Build-Max-Heap**: os nós i+1..n são raízes de heaps de máximo.
- **Heapsort**: A[1..i] é heap com os i menores; A[i+1..n] tem os n−i maiores, ordenados.
- **Corretude de algoritmo recursivo**: indução no tamanho (caso-base correto + chamadas menores corretas ⇒ combinação correta).

### Análise da inserção (custo × vezes, tⱼ = nº de testes do while)
- Melhor (ordenado): tⱼ = 1 → an + b → **Θ(n)**.
- Pior (inverso): tⱼ = j → Σ j = n(n+1)/2 − 1 → an² + bn + c → **Θ(n²)**.
- Médio: tⱼ ≈ j/2 → **Θ(n²)**.
- Por que pior caso: é garantia (limite superior), acontece com frequência, médio costuma ser tão ruim quanto.

---

## 2. Notação assintótica (cap. 3)
| | Definição | Ideia | ≈ |
|---|---|---|---|
| Θ(g) | ∃c1,c2,n0: c1g ≤ f ≤ c2g | justo | = |
| O(g) | ∃c,n0: f ≤ cg | superior | ≤ |
| Ω(g) | ∃c,n0: f ≥ cg | inferior | ≥ |
| o(g) | ∀c ∃n0: f < cg (lim f/g = 0) | superior estrito | < |
| ω(g) | ∀c ∃n0: f > cg (lim f/g = ∞) | inferior estrito | > |

- **f = Θ(g) ⇔ f = O(g) e f = Ω(g)** (Teorema 3.1).
- O/Ω **não** são pior/melhor caso: são limites de funções.
- Transitividade (todas), reflexividade (Θ,O,Ω), simetria (Θ), transposição (f=O(g) ⇔ g=Ω(f); f=o(g) ⇔ g=ω(f)). Não há tricotomia.
- Polinômio de grau d (coef. líder > 0) = Θ(nᵈ). Termo dominante: n² + n lg n + n = Θ(n²).
- Exemplo de aula: f = n lg n + 5n + 7 → O(n²) ✓, O(n lg n) ✓, O(n) ✗, Ω(n²) ✗, Ω(n lg n) ✓, Ω(n) ✓ → **Θ(n lg n)**.
- Prova por definição: ½n² − 3n = Θ(n²) com c1 = 1/14, c2 = 1/2, n0 = 7.

**Ordem de crescimento:**
1 < lg* n < lg lg n < lg n < lg² n < √n < n < n lg n = Θ(lg n!) < n² < n² lg n < n³ < 2ⁿ < 3ⁿ < n! < nⁿ

- lg⁽²⁾n = lg lg n ≠ lg²n = (lg n)². Polilog < polinômio < exponencial (base > 1). n! = o(nⁿ), n! = ω(2ⁿ).
- 2ⁿ⁺¹ = O(2ⁿ) ✓; 2²ⁿ = 4ⁿ ≠ O(2ⁿ).

**Identidades e somas:** a^(log_b n) = n^(log_b a); log_b a = log_c a / log_c b; 2^(lg n) = n.
Σk = n(n+1)/2; Σxᵏ (k=0..n) = (xⁿ⁺¹−1)/(x−1); Σ_{k≥0} xᵏ = 1/(1−x) se |x|<1; Σ1/k ≈ ln n; Σ lg k ≈ n lg n; Σ h/2ʰ = 2.

---

## 3. Recorrências (cap. 4, S02)
- **Divisão e conquista**: dividir, conquistar, combinar → T(n) = aT(n/b) + D(n) + C(n).
- Exemplos-base: fatorial/mult recursiva T(n) = T(n−1) + O(1) = Θ(n); busca binária T(n/2) + O(1) = Θ(lg n); merge 2T(n/2) + Θ(n) = Θ(n lg n).

### Substituição repetida (expansão)
T(n) = T(n−1) + 1 = T(n−2) + 2 = ... = T(1) + (n−1) = Θ(n).
T(n) = T(n−1) + n = n + (n−1) + ... + 1 = Θ(n²).

### Método da substituição
1. Chutar; 2. provar por indução achando constantes.
Ex.: T(n) = 2T(⌊n/2⌋) + n, chute T(n) ≤ cn lg n → ≤ cn lg n − cn + n ≤ cn lg n se c ≥ 1; base com n0 = 2 (T(2)=4, T(3)=5, c ≥ 2).
- Se não fecha por uma constante: subtrair termo menor (cn − d). Nunca concluir "cn + n = O(n)".
- Troca de variável: T(n) = 2T(√n) + lg n → m = lg n → S(m) = 2S(m/2) + m → Θ(lg n · lg lg n).

### Árvore de recursão
aT(n/b) + f(n): nível j tem aʲ nós de custo f(n/bʲ); altura log_b n; n^(log_b a) folhas.
- 2T(n/2) + cn: cada nível cn, lg n + 1 níveis → Θ(n lg n).
- 3T(n/4) + cn²: níveis (3/16)ʲcn² (geométrica decrescente) → raiz domina → Θ(n²).
- T(n/3) + T(2n/3) + cn (ou quicksort 9:1): ≤ cn por nível, altura Θ(lg n) → Θ(n lg n).

### Teorema mestre: T(n) = aT(n/b) + f(n), a ≥ 1, b > 1 — comparar f com n^(log_b a)
| Caso | Condição | Resposta |
|---|---|---|
| 1 | f = O(n^(log_b a − ε)) | Θ(n^(log_b a)) — folhas dominam |
| 2 | f = Θ(n^(log_b a) · lgᵏ n), k ≥ 0 | Θ(n^(log_b a) · lgᵏ⁺¹ n) — níveis iguais |
| 3 | f = Ω(n^(log_b a + ε)) **e** a·f(n/b) ≤ c·f(n), c < 1 | Θ(f(n)) — raiz domina |
- Atalho com f = nᵏ: bᵏ < a → caso 1; bᵏ = a → caso 2; bᵏ > a → caso 3 (regularidade vale com c = a/bᵏ).
- Diferença precisa ser **polinomial** (fator n^ε). Versão básica (k = 0) tem lacunas: 2T(n/2) + n lg n só sai pela versão estendida (k=1) → Θ(n lg² n).
- **Não se aplica** a T(n−1)+…, a subproblemas de tamanhos diferentes, nem a a < 1.

| Recorrência | Resposta |
|---|---|
| 9T(n/3)+n | Θ(n²) (caso 1) |
| T(2n/3)+1 | Θ(lg n) (caso 2) |
| 3T(n/4)+n lg n | Θ(n lg n) (caso 3) |
| 2T(n/2)+n lg n | Θ(n lg² n) (estendida) |
| 2T(n/2)+n² | Θ(n²) (caso 3) |
| 4T(n/2)+n lg n | Θ(n²) (caso 1) |
| 27T(n/3)+n³ | Θ(n³ lg n) (caso 2) |
| 5T(n/4)+n² | Θ(n²) (caso 3) |
| 8T(n/2)+n² | Θ(n³) |
| 7T(n/2)+n² (Strassen) | Θ(n^(lg 7)) ≈ n^2,81 |
| 4T(n/2)+n | Θ(n²) |
| 3T(n/2)+n | Θ(n^(lg 3)) |
| T(n/2)+n² | Θ(n²) |
| T(n−1)+n | Θ(n²) |
| 2T(n−1)+1 | Θ(2ⁿ) |

### Problemas de D&C do cap. 4
- Subarranjo máximo: força bruta Θ(n²); D&C (esquerda / direita / cruzando o meio em Θ(n)) → Θ(n lg n); Kadane Θ(n).
- Matrizes: direto Θ(n³); D&C com 8 produtos Θ(n³); Strassen com 7 produtos Θ(n^(lg 7)). 8T(n/2) ≠ T(n/2): constante do termo recursivo não some.

---

## 4. Ordenação por comparação
### Mergesort (cap. 2, S02)
- Divide no meio (Θ(1)), ordena metades, **merge Θ(n)** (sentinelas ∞). T = 2T(n/2) + Θ(n) = **Θ(n lg n)** sempre. Estável, Θ(n) extra.

### Quicksort (cap. 7, S03)
- PARTITION (Lomuto, pivô = último) em **Θ(n)**; combinar = nada.
- Pior: T(n−1) + Θ(n) = **Θ(n²)** (já ordenado, inverso, todos iguais). Melhor: 2T(n/2) + Θ(n) = Θ(n lg n). Qualquer proporção constante (9:1, 99:1) → O(n lg n). Esperado (aleatorizado) Θ(n lg n): zᵢ e zⱼ comparados com prob. 2/(j−i+1) → E[X] = O(n lg n).
- In place, não estável. Recursão na parte menor → pilha O(lg n).

### Merge × Quick (anotação 08/10: "possível de ser cobrado")
| | Merge | Quick |
|---|---|---|
| Trabalho | na **combinação** (merge) | na **divisão** (partition) |
| Divisão | trivial, no meio | depende do pivô |
| Pior caso | Θ(n lg n) | Θ(n²) |
| Esperado | Θ(n lg n) | Θ(n lg n), constante menor |
| Memória | Θ(n) extra | in place |
| Estável | sim | não |

### Heaps e heapsort (cap. 6, S04)
- Heap = árvore binária quase completa em array; max-heap: pai ≥ filhos (máximo na raiz); altura ⌊lg n⌋.
- Índices base 1: pai ⌊i/2⌋, esq 2i, dir 2i+1; base 0 (slide): pai ⌊(i−1)/2⌋, esq 2i+1, dir 2i+2. Folhas: ⌊n/2⌋+1..n.
- **MAX-HEAPIFY**: desce o elemento; T(n) ≤ T(2n/3) + Θ(1) = **O(lg n)** (O(h)).
- **BUILD-MAX-HEAP**: heapify de ⌊n/2⌋ até 1; parece O(n lg n), mas é **O(n)** (≤ n/2ʰ⁺¹ nós de altura h; Σ h/2ʰ = 2).
- **HEAPSORT**: build + (n−1)×(troca raiz com último, diminui heap, heapify) → **Θ(n lg n)**, in place, não estável.
- **Fila de prioridade (max)**: maximum Θ(1); extract-max, increase-key (sobe), insert (folha −∞ + increase-key), delete → O(lg n). Lista ordenada: extract O(1) mas insert/increase O(n).

### Limite inferior (cap. 8)
- Árvore de decisão: folhas ≥ n!, altura h ≥ lg(n!) = **Ω(n lg n)** comparações no pior caso (e médio). Merge e heap são ótimos.

---

## 5. Ordenação linear (cap. 8, S05)
- **Counting sort** (inteiros 0..k): conta (C[v] = nº iguais a v), acumula (C[v] = nº ≤ v), percorre A **de trás para frente** colocando em B. **Θ(n + k)**, estável, não in place.
  Ex.: A = ⟨2,5,3,0,2,3,0,3⟩ → C = [2,0,2,3,0,1] → acumulado [2,2,4,7,7,8] → B = ⟨0,0,2,2,3,3,3,5⟩.
- **Radix sort**: do dígito **menos** significativo ao mais, com ordenação **estável** → **Θ(d(n + k))**; b bits com r = lg n → Θ(bn/lg n). Inteiros 0..n³−1 → base n → O(n).
- **Bucket sort** (uniforme em [0,1)): n baldes, A[i] → balde ⌊n·A[i]⌋, inserção em cada, concatena. Médio **Θ(n)** (E[nᵢ²] = 2 − 1/n); pior Θ(n²) (merge nos baldes → O(n lg n)).

### Tabela geral de ordenações
| | Melhor | Médio | Pior | In place | Estável |
|---|---|---|---|---|---|
| Inserção | n | n² | n² | sim | sim |
| Seleção | n² | n² | n² | sim | não |
| Merge | n lg n | n lg n | n lg n | não | sim |
| Heap | n lg n | n lg n | n lg n | sim | não |
| Quick | n lg n | n lg n | n² | sim | não |
| Counting | n+k | n+k | n+k | não | sim |
| Radix | d(n+k) | d(n+k) | d(n+k) | não | sim |
| Bucket | n | n | n² | não | sim |

---

## 6. Técnicas: força bruta × D&C × PD × guloso (S03, cap. 15)
- **Fibonacci**: recursivo exponencial (fibo(40) ≈ 38 s) × PD/memoização **Θ(n)** (≈ 27 ms).
- **Moeda (menor nº de moedas)**: força bruta ótima mas exponencial; **guloso** (maior moeda possível) só é ótimo em sistemas **canônicos** ({6,4,1}, valor 8: guloso 6+1+1, ótimo 4+4); **PD** dp[v] = min(dp[v−c] + 1), dp[0] = 0 → ótimo em **O(V·n)**.
- **PD** precisa de **subestrutura ótima** (prova "recortar e colar") + **subproblemas sobrepostos**. Top-down com memoização ou bottom-up. Tempo ≈ nº de subproblemas × nº de escolhas.
- Recorrências clássicas (só reconhecer): corte de hastes rₙ = max(pᵢ + rₙ₋ᵢ) → Θ(n²); cadeia de matrizes m[i,j] = min(m[i,k] + m[k+1,j] + p_{i−1}p_k p_j) → Θ(n³); LCS c[i,j] → Θ(mn).

---

## 7. Estruturas de dados elementares (cap. 10, aulas de C)
- **Pilha (LIFO)**: push/pop no topo, O(1). Vetor: topo = 0 vazia.
- **Fila (FIFO)**: enqueue no fim, dequeue no início, O(1). Vetor circular do livro: vazia se início = fim, cheia se início = fim + 1 (cabe n−1). Com contador (aulas): fim = (início + tam) % cap; início para trás = (início − 1 + cap) % cap.
- **Deque**: insere/remove nas duas pontas, O(1).
- **Lista ligada**: busca Θ(n); inserir no início O(1); remover dado o nó O(1) na dupla (O(n) na simples, precisa do anterior); remover por chave Θ(n). Sentinela L.nil → lista circular dupla, simplifica código, não muda complexidade.
- Fila com 2 pilhas: enqueue O(1), dequeue O(n) pior / O(1) amortizado. Pilha com 2 filas: um dos dois O(n).
- Fila encadeada precisa de ponteiro para o **fim** (enqueue O(1)). Pilha duplamente encadeada não faz sentido.
- size percorrendo O(n) × com contador O(1); destroy O(n); init O(1).
- Árvores: binária (p, esquerdo, direito); muitos filhos → **filho-esquerdo, irmão-direito** (O(n) espaço); percorrer O(n).

| Lista | Busca | Insere | Remove (com nó) | Mín | Sucessor |
|---|---|---|---|---|---|
| Não ordenada simples | n | 1 | n | n | n |
| Ordenada simples | n | n | n | 1 | 1 |
| Não ordenada dupla | n | 1 | 1 | n | n |
| Ordenada dupla | n | n | 1 | 1 | 1 |

---

## 8. Pegadinhas conhecidas
1. Ω ≠ "pior caso"; O ≠ "pior caso". São limites.
2. "No mínimo O(n²)" não tem sentido.
3. BUILD-MAX-HEAP é O(n), não O(n lg n).
4. Quicksort é Θ(n²) em vetor já ordenado; inserção é Θ(n) nele.
5. Busca binária na inserção não melhora para n lg n (os deslocamentos continuam Θ(n)).
6. Radix exige ordenação estável e começa pelo dígito menos significativo.
7. Counting percorre de trás para frente para ser estável.
8. Guloso da moeda falha em sistemas não canônicos.
9. Teorema mestre exige diferença polinomial e regularidade no caso 3; não resolve T(n−1).
10. 8T(n/2) ≠ T(n/2).
