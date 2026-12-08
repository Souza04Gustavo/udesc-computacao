# Atividade 02 — Cormen, Capítulos 1, 2, 3 e 4

Legenda: **[FOLHA]** = sugestão para levar na folha A4 da prova.

---

## Capítulo 1 — O papel dos algoritmos na computação

### Conceitos
- **Algoritmo**: procedimento computacional bem definido que recebe uma entrada e produz uma saída; sequência de passos que transforma a entrada na saída. É uma ferramenta para resolver um **problema computacional bem especificado** (o enunciado diz a relação entrada → saída desejada).
- **Problema de ordenação** (formal): entrada ⟨a1, ..., an⟩; saída: permutação ⟨a'1, ..., a'n⟩ com a'1 ≤ a'2 ≤ ... ≤ a'n.
- **Instância**: uma entrada concreta do problema (ex.: ⟨31, 41, 59, 26, 41, 58⟩).
- **Algoritmo correto**: para **toda** instância de entrada, **para** (termina) com a saída correta. Incorreto = pode não parar ou parar com resposta errada (às vezes útil se a taxa de erro for controlada, ex.: teste de primos).
- **Estrutura de dados**: modo de armazenar e organizar dados para facilitar acesso e modificação; nenhuma serve para tudo.
- Problemas típicos: muitas soluções candidatas (achar a melhor é o desafio) e aplicações práticas. Exemplos citados: caminho mínimo (cap. 24), subsequência comum mais longa (PD, cap. 15), ordenação topológica (cap. 22, n! ordenações possíveis), envoltória convexa (cap. 33), FFT.
- **NP-completos**: ninguém achou algoritmo eficiente nem provou que não existe; se um tiver solução eficiente, todos têm; alguns são parecidos com problemas fáceis. Ex.: **caixeiro-viajante** → usar algoritmos de aproximação (cap. 35).
- **Paralelismo**: limite físico do clock → vários núcleos → algoritmos multithread (cap. 27).

### Algoritmos como tecnologia (seção 1.2)
- Mesmo com computador infinitamente rápido, ainda estudaríamos algoritmos para provar que terminam com a resposta correta.
- Eficiência do algoritmo importa mais que hardware. Exemplo clássico (ordenar n = 10⁷ números):
  - Computador A: 10¹⁰ instr/s, inserção otimizada **2n²** → 2·10¹⁴ / 10¹⁰ = **20.000 s (≈5,5 h)**.
  - Computador B: 10⁷ instr/s (1000× mais lento), intercalação ruim **50 n lg n** → ≈ **1.163 s (< 20 min)**.
  - B é ~**17× mais rápido**. Com 10⁸ números: inserção > 23 dias, intercalação < 4 h.
- Inserção ≈ c1·n², intercalação ≈ c2·n lg n, com c1 < c2: para n pequeno a inserção ganha, mas sempre existe um **ponto de corte** a partir do qual a intercalação vence.

### Exercícios resolvidos
- **1.2-2**: inserção 8n² vs intercalação 64 n lg n. 8n² < 64 n lg n ⇔ n < 8 lg n ⇔ **2 ≤ n ≤ 43**.
- **1.2-3**: menor n com 100n² < 2ⁿ → **n = 15** (n=14: 19.600 > 16.384; n=15: 22.500 < 32.768).
- **1.1-2**: outras medidas de eficiência: memória, energia, largura de banda, custo, espaço em disco.
- **1.1-4**: caminho mínimo e caixeiro-viajante: ambos buscam rota de custo mínimo em grafo; caminho mínimo tem algoritmo eficiente, caixeiro-viajante é NP-completo (precisa visitar todos e voltar).
- **Problema 1-1** (maior n resolvido em tempo t, f(n) em µs): resolver f(n) = t em µs. Ex.: 1 s = 10⁶ µs → lg n: n = 2^(10⁶); √n: 10¹²; n: 10⁶; n²: 1000; n³: 100; 2ⁿ: 19; n!: 9.

---

## Capítulo 2 — Dando a partida

### 2.1 Ordenação por inserção (Insertion-Sort)
- Funciona como ordenar cartas na mão: pega a próxima carta e insere na posição certa entre as já ordenadas (comparando da direita para a esquerda).
- Ordena **no lugar** (in place): no máximo um número constante de elementos fora do arranjo.

```
INSERTION-SORT(A)
1 for j = 2 to A.comprimento
2     chave = A[j]
3     // insere A[j] na sequência ordenada A[1..j-1]
4     i = j - 1
5     while i > 0 and A[i] > chave
6         A[i+1] = A[i]
7         i = i - 1
8     A[i+1] = chave
```

### Invariante de laço (prova de corretude) [FOLHA]
- Invariante da inserção: *no início de cada iteração do for, A[1..j−1] contém os elementos originalmente em A[1..j−1], porém ordenados.*
- Três propriedades a mostrar:
  1. **Inicialização**: verdadeiro antes da 1ª iteração (j = 2 → A[1..1] tem 1 elemento, trivialmente ordenado).
  2. **Manutenção**: se é verdadeiro antes de uma iteração, continua verdadeiro antes da próxima (o corpo desloca os maiores para a direita e insere A[j] no lugar certo).
  3. **Término**: quando o laço acaba, o invariante dá uma propriedade útil (j = n+1 → A[1..n] ordenado → algoritmo correto).
- Analogia com indução: inicialização = base; manutenção = passo indutivo. Diferença: a "indução" para no término.
- **Isso é exatamente o que a prova pede ("justifique a corretude")**.

### Convenções de pseudocódigo
- Recuo = bloco; contador do laço mantém o valor após sair (j = n+1); `to`/`downto`/`by`; `//` comentário; variáveis locais; arranjo/objeto = ponteiro; parâmetros por valor (mas o ponteiro do objeto é copiado, então alterar x.f é visível); `and`/`or` com curto-circuito; NIL = ponteiro vazio.

### 2.2 Análise de algoritmos
- **Modelo RAM**: um processador, instruções uma após a outra, sem concorrência; operações aritméticas, movimentação de dados e controle custam **tempo constante**; palavra de c lg n bits (c ≥ 1 constante); não modela cache/memória virtual.
- **Tamanho da entrada**: depende do problema (nº de itens, nº de bits, vértices + arestas).
- **Tempo de execução**: nº de passos primitivos; cada linha i custa ci constante.
- Análise da inserção com tⱼ = nº de vezes que o teste do while roda para cada j:
  - **Melhor caso** (já ordenado): tⱼ = 1 → T(n) = an + b → **linear, Θ(n)**.
  - **Pior caso** (ordem inversa): tⱼ = j → Σ j = n(n+1)/2 − 1 → T(n) = an² + bn + c → **quadrático, Θ(n²)**.
  - **Caso médio**: tⱼ ≈ j/2 → **ainda quadrático, Θ(n²)**.
- **Por que focar no pior caso** (3 razões): (1) é um limite superior garantido para qualquer entrada; (2) ocorre com frequência (ex.: busca de item ausente); (3) o caso médio costuma ser quase tão ruim quanto o pior.
- **Ordem de crescimento**: considerar só o termo dominante e ignorar a constante → Θ(n²). Um algoritmo é mais eficiente se seu pior caso tem ordem de crescimento menor (para n grande).

### 2.3 Projeto de algoritmos — Divisão e conquista
- Inserção = abordagem **incremental**.
- **Divisão e conquista** (3 passos em cada nível): [FOLHA]
  1. **Dividir** em subproblemas menores do mesmo tipo.
  2. **Conquistar** resolvendo recursivamente (ou diretamente se pequenos).
  3. **Combinar** as soluções.
- **Merge-Sort**: divide em 2 metades de n/2, ordena recursivamente, **intercala** (merge). Recursão para quando o tamanho é 1.
- **MERGE(A, p, q, r)**: copia A[p..q] para L e A[q+1..r] para R, coloca **sentinelas ∞** no fim de cada um, e repete r−p+1 vezes "pega o menor entre L[i] e R[j]". Custo **Θ(n)**.
  - Invariante do merge: no início de cada iteração, A[p..k−1] contém os k−p menores elementos de L e R, ordenados, e L[i], R[j] são os menores ainda não copiados.

```
MERGE-SORT(A, p, r)
1 if p < r
2     q = ⌊(p + r)/2⌋
3     MERGE-SORT(A, p, q)
4     MERGE-SORT(A, q+1, r)
5     MERGE(A, p, q, r)
```

- **Recorrência geral de D&C**: T(n) = Θ(1) se n ≤ c; senão **T(n) = aT(n/b) + D(n) + C(n)** (a subproblemas de tamanho n/b, D = custo de dividir, C = custo de combinar).
- **Merge-sort**: D(n) = Θ(1) (calcula o meio), conquistar = 2T(n/2), C(n) = Θ(n) → **T(n) = 2T(n/2) + Θ(n) = Θ(n lg n)**.
- **Árvore de recursão** do merge-sort (T(n) = 2T(n/2) + cn): cada nível custa **cn**; há **lg n + 1 níveis**; total cn lg n + cn = **Θ(n lg n)**.

### Exercícios resolvidos (cap. 2)
- **2.1-3** (busca linear): `for i = 1 to n: if A[i] == v return i; return NIL`. Invariante: no início de cada iteração, v não aparece em A[1..i−1]. Término: ou achou, ou i = n+1 e v não está em A.
- **2.2-1**: n³/1000 − 100n² − 100n + 3 = **Θ(n³)**.
- **2.2-2** (seleção): acha o menor e troca com A[1], o 2º menor com A[2]... Invariante: A[1..j−1] tem os j−1 menores elementos, ordenados. Só precisa ir até n−1 porque o último fica automaticamente sendo o maior. **Melhor e pior caso: Θ(n²)** (sempre varre todo o restante).
- **2.2-3** (busca linear): em média verifica (n+1)/2 elementos; no pior caso n. **Ambos Θ(n)**.
- **2.2-4**: para ter bom melhor caso, testar um caso especial no início e devolver uma resposta pré-calculada.
- **2.3-3**: indução para T(n) = 2 se n = 2; 2T(n/2) + n se n = 2^k > 2 → T(n) = n lg n. Base: T(2) = 2 = 2 lg 2. Passo: T(2^(k+1)) = 2·2^k·k + 2^(k+1) = 2^(k+1)(k+1).
- **2.3-4** (inserção recursiva): **T(n) = T(n−1) + Θ(n) → Θ(n²)**.
- **2.3-5** (busca binária): compara com o meio e descarta metade → **T(n) = T(n/2) + Θ(1) = Θ(lg n)**.
- **2.3-6**: usar busca binária na inserção **não** melhora para Θ(n lg n): acha a posição em Θ(lg n), mas ainda precisa **deslocar** até j−1 elementos → continua Θ(n²).
- **2.3-7**: soma x com dois elementos em Θ(n lg n): ordenar (merge-sort) e depois, para cada elemento s, busca binária por x − s (ou dois ponteiros nas pontas).
- **Problema 2-1** (inserção nas folhas do merge-sort): ordenar n/k listas de tamanho k: Θ(nk); intercalar: Θ(n lg(n/k)); total Θ(nk + n lg(n/k)); maior k mantendo Θ(n lg n): **k = Θ(lg n)**; na prática, escolher k experimentalmente.
- **Problema 2-2** (bubblesort): também precisa provar que A' é uma permutação de A; pior caso **Θ(n²)**, igual à inserção (mas sem a vantagem do melhor caso linear).
- **Problema 2-3** (Horner): regra de Horner **Θ(n)**; algoritmo ingênuo calculando cada xᵏ do zero **Θ(n²)**.
- **Problema 2-4** (inversões: i < j e A[i] > A[j]):
  - ⟨2, 3, 8, 6, 1⟩ → (2,1), (3,1), (8,6), (8,1), (6,1).
  - Máximo de inversões: arranjo em ordem decrescente ⟨n, ..., 1⟩, com **n(n−1)/2** inversões.
  - Tempo da inserção = **Θ(n + nº de inversões)** (cada deslocamento desfaz exatamente uma inversão).
  - Contar inversões em Θ(n lg n): modificar o merge-sort (no merge, quando R[j] < L[i], soma o número de elementos restantes em L).

---

## Capítulo 3 — Crescimento de funções

### 3.1 Notação assintótica — definições formais [FOLHA]

| Notação | Definição | Significado | Analogia |
|---|---|---|---|
| f = Θ(g) | ∃ c1, c2, n0 > 0: 0 ≤ c1·g(n) ≤ f(n) ≤ c2·g(n), ∀ n ≥ n0 | limite **justo** (restrito) | a = b |
| f = O(g) | ∃ c, n0 > 0: 0 ≤ f(n) ≤ c·g(n), ∀ n ≥ n0 | limite **superior** | a ≤ b |
| f = Ω(g) | ∃ c, n0 > 0: 0 ≤ c·g(n) ≤ f(n), ∀ n ≥ n0 | limite **inferior** | a ≥ b |
| f = o(g) | **∀** c > 0 ∃ n0: 0 ≤ f(n) < c·g(n), ∀ n ≥ n0 | superior **não justo**; lim f/g = 0 | a < b |
| f = ω(g) | **∀** c > 0 ∃ n0: 0 ≤ c·g(n) < f(n), ∀ n ≥ n0 | inferior **não justo**; lim f/g = ∞ | a > b |

- Diferença O × o: no O vale para **alguma** constante c; no o vale para **todas**. Ex.: 2n = o(n²), mas 2n² ≠ o(n²). n²/2 = ω(n), mas n²/2 ≠ ω(n²).
- **Teorema 3.1**: f = Θ(g) ⇔ f = O(g) **e** f = Ω(g). [FOLHA]
- Θ, O e Ω **não** significam pior/melhor caso! São limites de funções. Dá para ter "pior caso Ω(n²)" e "melhor caso O(n)".
- Exemplo provado no livro: ½n² − 3n = Θ(n²) com **c1 = 1/14, c2 = 1/2, n0 = 7** (dividir tudo por n²: c1 ≤ ½ − 3/n ≤ c2).
- 6n³ ≠ Θ(n²): suponha 6n³ ≤ c2·n² → n ≤ c2/6, impossível para n arbitrariamente grande.
- Qualquer polinômio de grau d com coeficiente líder positivo é **Θ(n^d)**. Constante = Θ(1).
- an + b (a > 0) é O(n²) também (O não precisa ser justo).
- "O tempo de execução é O(n²)" = existe uma função O(n²) que limita o tempo para **qualquer** entrada (ou seja, o pior caso é O(n²)).
- "O tempo de execução é Ω(g)" = limite inferior para **qualquer** entrada = limite inferior do **melhor caso**. Inserção: tempo é Ω(n) e O(n²); **não** é Ω(n²) (entrada ordenada roda em Θ(n)), mas o **pior caso** é Ω(n²).
- Notação dentro de fórmulas = **função anônima**: 2n² + 3n + 1 = 2n² + Θ(n). Lado esquerdo: "para qualquer escolha de função à esquerda, existe uma à direita que torna válido" (o lado direito é mais grosseiro).

### Propriedades [FOLHA]
- **Transitividade**: vale para Θ, O, Ω, o, ω.
- **Reflexividade**: f = Θ(f), f = O(f), f = Ω(f).
- **Simetria**: f = Θ(g) ⇔ g = Θ(f).
- **Simetria de transposição**: f = O(g) ⇔ g = Ω(f); f = o(g) ⇔ g = ω(f).
- **Não vale tricotomia**: nem toda função é comparável. Ex.: n e n^(1 + sen n).

### 3.2 Notações padrão e funções comuns
- **Monotonicidade**: crescente (m ≤ n ⇒ f(m) ≤ f(n)), estritamente crescente (m < n ⇒ f(m) < f(n)).
- **Piso e teto**: x − 1 < ⌊x⌋ ≤ x ≤ ⌈x⌉ < x + 1; ⌈n/2⌉ + ⌊n/2⌋ = n; ⌈⌈n/a⌉/b⌉ = ⌈n/(ab)⌉.
- **Módulo**: a mod n = a − ⌊a/n⌋·n; a ≡ b (mod n) se têm o mesmo resto.
- **Polinomialmente limitada**: f(n) = O(n^k) para alguma constante k.
- **Exponenciais**: lim n^b / a^n = 0 para a > 1 → **n^b = o(a^n)**: qualquer exponencial (base > 1) cresce mais rápido que qualquer polinômio. eˣ ≥ 1 + x.
- **Logaritmos**: lg = log₂; ln = logₑ; **lg^k n = (lg n)^k** (potência); **lg lg n = lg(lg n)** (composição). lg n + k = (lg n) + k.
  - Trocar a base muda só por constante → por isso se escreve "lg n" dentro de O.
  - **lg^b n = o(n^a)** para qualquer a > 0: qualquer polinômio cresce mais rápido que qualquer polilogaritmo.
- **Fatorial**: n! ≤ n^n. **Stirling**: n! = √(2πn)(n/e)^n (1 + Θ(1/n)). Consequências: **n! = o(n^n)**, **n! = ω(2^n)**, **lg(n!) = Θ(n lg n)**.
- **Iteração funcional**: f^(i)(n) = f aplicada i vezes. **lg^(i) n ≠ lg^i n**.
- **Logaritmo iterado lg* n**: quantas vezes aplicar lg até chegar a ≤ 1. Cresce muito devagar: lg* 2 = 1, lg* 4 = 2, lg* 16 = 3, lg* 65536 = 4, lg*(2^65536) = 5. Na prática nunca passa de 5.
- **Fibonacci**: F0 = 0, F1 = 1, Fi = Fi−1 + Fi−2. Razão áurea φ = (1 + √5)/2 ≈ 1,618 e conjugado φ̂ = (1 − √5)/2 ≈ −0,618 (raízes de x² = x + 1). Fi = (φ^i − φ̂^i)/√5 = φ^i/√5 arredondado → **cresce exponencialmente**.

### Identidades úteis [FOLHA]
- a^(log_b c) = c^(log_b a) → **a^(log_b n) = n^(log_b a)** (nº de folhas da árvore de recursão!)
- log_b a = log_c a / log_c b; log_b(1/a) = −log_b a; log_b a = 1/log_a b
- lg(ab) = lg a + lg b; lg(a^n) = n lg a; 2^(lg n) = n; 4^(lg n) = n²; n^(1/lg n) = 2 (constante)
- Σ k (k=1..n) = n(n+1)/2; Σ x^k (k=0..n) = (x^(n+1) − 1)/(x − 1); série geométrica infinita com |x| < 1: 1/(1 − x); harmônica Σ 1/k ≈ ln n

### Ordem crescente de funções [FOLHA]
1 < lg* n < lg lg n < lg n < lg² n < √n < n < n lg n = Θ(lg n!) < n² < n² lg n < n³ < 2^n < 3^n < n! < n^n < 2^(2^n)

### Exercícios resolvidos (cap. 3)
- **3.1-1**: max(f, g) = Θ(f + g): (f+g)/2 ≤ max(f,g) ≤ f + g → c1 = 1/2, c2 = 1.
- **3.1-2**: (n + a)^b = Θ(n^b) para b > 0: para n ≥ 2|a|, n/2 ≤ n + a ≤ 2n → c1 = (1/2)^b, c2 = 2^b, n0 = 2|a|.
- **3.1-3**: "o tempo é **no mínimo** O(n²)" não faz sentido: O é limite superior; "no mínimo" pede limite inferior (Ω). Qualquer tempo, até constante, é O(n²).
- **3.1-4**: 2^(n+1) = 2·2^n = **O(2^n)** (c = 2). 2^(2n) = 4^n **≠ O(2^n)** (4^n/2^n = 2^n → ∞).
- **3.1-6**: tempo é Θ(g) ⇔ pior caso O(g) e melhor caso Ω(g).
- **3.1-7**: o(g) ∩ ω(g) = ∅ (f não pode ser ao mesmo tempo < c·g e > c·g para todo c).
- **3.2-3**: lg(n!) = Θ(n lg n); n! = ω(2^n); n! = o(n^n).
- **3.2-4**: ⌈lg n⌉! **não** é polinomialmente limitada; ⌈lg lg n⌉! **é**.
- **3.2-5**: lg*(lg n) = lg* n − 1, e lg(lg* n) é bem menor → **lg*(lg n) é assintoticamente maior**.
- **Problema 3-1**: polinômio p(n) de grau d: k ≥ d → O(n^k); k ≤ d → Ω(n^k); k = d → Θ(n^k); k > d → o(n^k); k < d → ω(n^k).
- **Problema 3-4** (verdadeiro/falso): (a) f = O(g) ⇒ g = O(f): **falso** (n = O(n²)); (b) f + g = Θ(min(f,g)): **falso** (n + n² ≠ Θ(n)); (d) f = O(g) ⇒ 2^f = O(2^g): **falso** (2n = O(n), mas 4^n ≠ O(2^n)); (e) f = O(f²): falso se f < 1 (ex.: 1/n); (f) f = O(g) ⇒ g = Ω(f): **verdadeiro** (transposição); (g) f = Θ(f(n/2)): **falso** (4^n vs 2^n); (h) f + o(f) = Θ(f): **verdadeiro**.

---

## Capítulo 4 — Divisão e conquista

### Recorrências
- Recorrência = equação/desigualdade que descreve uma função em termos dela mesma para entradas menores.
- Formas comuns: T(n) = 2T(n/2) + Θ(n) (merge); T(n) = T(2n/3) + T(n/3) + Θ(n) (divisão desigual); T(n) = T(n−1) + Θ(1) (busca linear recursiva).
- Se a recorrência é uma desigualdade ≤, a solução é O; se ≥, é Ω.
- **Detalhes técnicos que ignoramos**: pisos/tetos (⌈n/2⌉, ⌊n/2⌋) e condições de contorno (T(n) = Θ(1) para n pequeno). Em geral não mudam a ordem de crescimento.
- **Três métodos**: substituição, árvore de recursão, método mestre. [FOLHA]

### 4.1 Problema do subarranjo máximo
- Motivação: ações; comprar uma vez e vender depois para lucro máximo. Comprar no menor e vender no maior **não** funciona sempre.
- Transformação: arranjo das **variações diárias**; achar o subarranjo contíguo de **maior soma** (só interessante se houver negativos).
- **Força bruta**: testar todos os C(n,2) pares → **Θ(n²)**.
- **Divisão e conquista**: o subarranjo máximo de A[low..high] está (1) inteiro na metade esquerda, (2) inteiro na direita, ou (3) **cruzando o meio**.
  - Os casos (1) e (2) são recursivos.
  - O caso (3) não é instância menor do problema (tem a restrição de cruzar o meio): FIND-MAX-CROSSING-SUBARRAY acha a melhor soma A[i..mid] (indo de mid para a esquerda) e a melhor A[mid+1..j] (indo para a direita) e soma, em **Θ(n)**. Faz parte do "combinar".
  - Retorna o maior dos três. Caso-base: 1 elemento.
  - **T(n) = 2T(n/2) + Θ(n) = Θ(n lg n)**.
- **4.1-1**: com todos negativos, retorna o subarranjo de 1 elemento com o **maior valor** (o menos negativo).
- **4.1-5** (algoritmo de Kadane): percorre da esquerda para a direita mantendo o melhor subarranjo terminando em j: melhor_terminando_em(j+1) = max(A[j+1], melhor_terminando_em(j) + A[j+1]) → **Θ(n)**, sem D&C.

### 4.2 Multiplicação de matrizes (Strassen)
- **Método direto** (3 laços aninhados): **Θ(n³)**.
- **D&C simples**: divide cada matriz em 4 blocos n/2 × n/2; C11 = A11B11 + A12B21 etc. → **8 multiplicações** + 4 somas Θ(n²); partição por índices Θ(1) → **T(n) = 8T(n/2) + Θ(n²) = Θ(n³)** (não ganha nada).
- **Cuidado**: a notação Θ absorve constantes, mas **8T(n/2) não vira T(n/2)**: o 8 define quantos filhos cada nó tem na árvore de recursão. [FOLHA]
- **Strassen**: só **7 multiplicações** recursivas, à custa de mais somas:
  1. Dividir A, B, C em blocos n/2 × n/2: Θ(1).
  2. Criar 10 matrizes S1..S10 (somas/diferenças): Θ(n²).
  3. Calcular 7 produtos P1..P7 recursivamente.
  4. Montar C11, C12, C21, C22 com somas/subtrações dos Pi: Θ(n²).
  - **T(n) = 7T(n/2) + Θ(n²) = Θ(n^(lg 7)) ≈ O(n^2,81)**.
- Na prática Strassen nem sempre é usado: (1) constante maior; (2) matrizes esparsas têm métodos melhores; (3) menos estável numericamente; (4) submatrizes gastam espaço. Usa-se Strassen acima de um "ponto de passagem" e o método simples abaixo.
- Melhor conhecido (na época): Coppersmith-Winograd O(n^2,376); limite inferior óbvio Ω(n²).
- **4.2-7**: números complexos (a+bi)(c+di) com 3 multiplicações: P1 = ac, P2 = bd, P3 = (a+b)(c+d); real = P1 − P2; imaginária = P3 − P1 − P2.
- **4.2-4**: matrizes 3×3 com k multiplicações → T(n) = kT(n/3) + Θ(n²) = Θ(n^(log₃ k)); log₃ k < lg 7 ⇔ k < 3^(lg 7) ≈ 21,85 → **k = 21**.

### 4.3 Método da substituição [FOLHA]
1. **Chutar** a forma da solução.
2. Provar por **indução** e achar as constantes.
- Exemplo: T(n) = 2T(⌊n/2⌋) + n, chute T(n) ≤ cn lg n:
  T(n) ≤ 2c⌊n/2⌋lg(⌊n/2⌋) + n ≤ cn lg(n/2) + n = cn lg n − cn + n ≤ cn lg n, se **c ≥ 1**.
- **Condição de contorno**: se T(1) = 1, então T(1) ≤ c·1·lg 1 = 0 falha. Solução: usar n0 = 2 e os casos-base T(2) = 4 e T(3) = 5 na prova (vale com **c ≥ 2**). Caso-base da recorrência ≠ caso-base da prova.
- **Como chutar**: comparar com recorrências conhecidas (T(n) = 2T(n/2 + 17) + n continua O(n lg n)); ou provar limites frouxos (Ω(n), O(n²)) e ir apertando.
- **Sutileza (subtrair termo de ordem menor)**: T(n) = T(⌊n/2⌋) + T(⌈n/2⌉) + 1. Chute T(n) ≤ cn dá cn + 1 (não fecha!). Chute **T(n) ≤ cn − d**: T(n) ≤ cn − 2d + 1 ≤ cn − d se d ≥ 1. ✓
- **Armadilha**: "provar" T(n) ≤ cn + n = O(n) está **errado**: é preciso provar a forma **exata** da hipótese (T(n) ≤ cn).
- **Troca de variáveis**: T(n) = 2T(√n) + lg n. Com m = lg n: T(2^m) = 2T(2^(m/2)) + m; S(m) = T(2^m) → S(m) = 2S(m/2) + m = O(m lg m) → **T(n) = O(lg n · lg lg n)**.

### 4.4 Método da árvore de recursão [FOLHA]
- Cada nó = custo de um subproblema; somar por nível e depois todos os níveis. Bom para gerar o chute (depois verificar por substituição) ou como prova se feito com cuidado.
- Exemplo T(n) = 3T(n/4) + cn²:
  - profundidade i: 3^i nós, cada um com custo c(n/4^i)² → nível custa **(3/16)^i · cn²**.
  - altura log₄ n; folhas: 3^(log₄ n) = **n^(log₄ 3)** folhas, total Θ(n^(log₄ 3)).
  - soma ≤ cn² · Σ(3/16)^i = (16/13)cn² + Θ(n^(log₄ 3)) = **O(n²)** → a raiz domina. Como a raiz já custa Θ(n²), é **Θ(n²)**.
- Exemplo T(n) = T(n/3) + T(2n/3) + cn: cada nível custa ≤ cn; caminho mais longo n → (2/3)n → ... → 1, altura **log_{3/2} n** → **O(n lg n)** (verificado por substituição com d ≥ c/(lg 3 − 2/3)). É também Ω(n lg n) (4.4-6) → Θ(n lg n).

### 4.5 Método mestre [FOLHA — o mais importante]
Para **T(n) = aT(n/b) + f(n)**, com **a ≥ 1, b > 1**, compare f(n) com **n^(log_b a)**:

| Caso | Condição | Solução | Intuição |
|---|---|---|---|
| 1 | f(n) = O(n^(log_b a − ε)), algum ε > 0 | Θ(n^(log_b a)) | folhas dominam |
| 2 | f(n) = Θ(n^(log_b a)) | Θ(n^(log_b a) · lg n) | custo igual em todos os níveis |
| 3 | f(n) = Ω(n^(log_b a + ε)), ε > 0, **e** a·f(n/b) ≤ c·f(n) com c < 1 (regularidade) | Θ(f(n)) | raiz domina |

- f precisa ser **polinomialmente** menor/maior (por um fator n^ε), não só menor/maior.
- Há **lacunas** entre os casos: nelas o método mestre (versão básica) **não se aplica**.
- **Versão estendida do caso 2** (Exercício 4.6-2, é a versão do slide do professor): se f(n) = Θ(n^(log_b a) · lg^k n), k ≥ 0, então **T(n) = Θ(n^(log_b a) · lg^(k+1) n)**.

Exemplos do livro:
| Recorrência | a, b, n^(log_b a) | Caso | Resposta |
|---|---|---|---|
| 9T(n/3) + n | 9, 3, n² | 1 | Θ(n²) |
| T(2n/3) + 1 | 1, 3/2, n⁰ = 1 | 2 | Θ(lg n) |
| 3T(n/4) + n lg n | 3, 4, n^0,793 | 3 (regularidade: 3(n/4)lg(n/4) ≤ (3/4)n lg n) | Θ(n lg n) |
| 2T(n/2) + n lg n | 2, 2, n | **lacuna** (n lg n / n = lg n não é polinomial) | Θ(n lg² n) pela versão estendida |
| 2T(n/2) + Θ(n) (merge, subarranjo máx.) | 2, 2, n | 2 | Θ(n lg n) |
| 8T(n/2) + Θ(n²) (matriz D&C) | 8, 2, n³ | 1 | Θ(n³) |
| 7T(n/2) + Θ(n²) (Strassen) | 7, 2, n^(lg 7) | 1 | Θ(n^(lg 7)) |

**Atenção para a prova**: o exercício 4 do slide (2T(n/2) + n lg n) é exatamente o exemplo que o **livro diz não se encaixar** no teorema mestre básico. Nas suas anotações a resposta foi "caso 2", que está certo **usando a versão estendida** (a do slide, com lg^k). Na prova, vale escrever: "pela versão estendida do caso 2, com k = 1, T(n) = Θ(n lg² n)".

### Exercícios resolvidos (cap. 4)
- **4.3-1**: T(n) = T(n−1) + n → **Θ(n²)**.
- **4.3-2**: T(n) = T(⌈n/2⌉) + 1 → **Θ(lg n)**.
- **4.3-9**: T(n) = 3T(√n) + lg n → m = lg n → S(m) = 3S(m/2) + m = Θ(m^(lg 3)) → **Θ((lg n)^(lg 3))**.
- **4.4-1**: 3T(n/2) + n → **Θ(n^(lg 3)) ≈ n^1,585**.
- **4.4-2**: T(n/2) + n² → **Θ(n²)**.
- **4.4-3**: 4T(n/2 + 2) + n → **Θ(n²)**.
- **4.4-4**: 2T(n−1) + 1 → **Θ(2^n)**.
- **4.4-7**: 4T(n/2) + cn → **Θ(n²)**.
- **4.4-8**: T(n−a) + T(a) + cn → **Θ(n²)**.
- **4.4-9**: T(αn) + T((1−α)n) + cn → **Θ(n lg n)**.
- **4.5-1** (todos com a = 2, b = 4, n^(log₄ 2) = √n):
  - a) 2T(n/4) + 1 → caso 1 → **Θ(√n)**
  - b) 2T(n/4) + √n → caso 2 → **Θ(√n lg n)**
  - c) 2T(n/4) + n → caso 3 → **Θ(n)**
  - d) 2T(n/4) + n² → caso 3 → **Θ(n²)**
- **4.5-2** (prof. César, aT(n/4) + Θ(n²) mais rápido que Strassen): log₄ a < lg 7 ⇔ a < 4^(lg 7) = 7² = 49 → **a = 48**.
- **4.5-3**: busca binária T(n) = T(n/2) + Θ(1): a = 1, b = 2, n⁰ = 1 → caso 2 → **Θ(lg n)**.
- **4.5-4**: 4T(n/2) + n² lg n: n^(log₂ 4) = n², f = n² lg n não é polinomialmente maior → **método mestre básico não se aplica**; pela versão estendida (k = 1): **Θ(n² lg² n)**.
- **4.5-5** (falha da regularidade): ex.: a = 1, b = 2, f(n) = n(2 − cos n).
- **Problema 4-1**:
  - a) 2T(n/2) + n⁴ → Θ(n⁴)
  - b) T(7n/10) + n → Θ(n)
  - c) 16T(n/4) + n² → Θ(n² lg n)
  - d) 7T(n/3) + n² → Θ(n²) (log₃ 7 ≈ 1,77 < 2)
  - e) 7T(n/2) + n² → Θ(n^(lg 7))
  - f) 2T(n/4) + √n → Θ(√n lg n)
  - g) T(n−2) + n² → Θ(n³)
- **Problema 4-3** (alguns): a) 4T(n/3) + n lg n → Θ(n^(log₃ 4)); c) 4T(n/2) + n²√n → Θ(n^2,5); e) 2T(n/2) + n/lg n → Θ(n lg lg n); g) T(n−1) + 1/n → Θ(lg n); h) T(n−1) + lg n → Θ(n lg n); j) √n·T(√n) + n → Θ(n lg lg n).

### 4.6 Prova do teorema mestre (ideia)
- Árvore de recursão de aT(n/b) + f(n): árvore a-ária, altura **log_b n**, **a^j nós** na profundidade j, cada um com custo f(n/b^j), e **n^(log_b a) folhas**.
- T(n) = Θ(n^(log_b a)) + Σ_{j=0}^{log_b n − 1} a^j f(n/b^j).
- Os 3 casos = custo total (1) **dominado pelas folhas**, (2) **distribuído igualmente** entre os níveis, (3) **dominado pela raiz**.
- Pisos e tetos não alteram o resultado (seção 4.6.2).
- **Akra-Bazzi** (notas do capítulo): resolve recorrências com subproblemas de tamanhos diferentes, como T(n/3) + T(2n/3) + O(n), onde o mestre não se aplica.

---

## Resumo para a folha A4 (atividade 02)
1. Tabela das 5 notações (definição + analogia ≤ ≥ = < >) e Teorema 3.1.
2. Ordem crescente de funções.
3. Identidades de log/exponencial + somatórios (aritmética, geométrica, harmônica).
4. Invariante de laço: inicialização, manutenção, término.
5. Teorema mestre (3 casos + regularidade + versão estendida com lg^k) e a tabela de exemplos.
6. Método de substituição: passos, truque de subtrair termo menor, troca de variáveis.
7. Árvore de recursão: nós por nível a^j, custo a^j f(n/b^j), altura log_b n, folhas n^(log_b a).
8. Complexidades: inserção (melhor Θ(n), pior/médio Θ(n²)), seleção Θ(n²), merge Θ(n lg n), busca linear Θ(n), busca binária Θ(lg n), subarranjo máximo (força bruta Θ(n²), D&C Θ(n lg n), Kadane Θ(n)), matrizes (Θ(n³), Strassen Θ(n^(lg 7)) ≈ n^2,81).
