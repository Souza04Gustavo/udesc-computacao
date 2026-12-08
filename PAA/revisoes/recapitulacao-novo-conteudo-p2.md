# PAA — Recapitulação do conteúdo novo da P2 (S06 a S09)

Prova: **quinta-feira, 03/12/2026** — conteúdo da P1 (ver `recapitulacao-geral.md`) **+ este conteúdo novo**.
Base: slides **S06** (Gulosos + Árvore Geradora Mínima), **S07** (Aproximação), **S08** (Hashing), **S09** (ABB + Rubro-negra) e Cormen 3ª ed. caps. **16, 23, 35, 11, 12, 13** (pasta `livro/`).
Atividades do Moodle que cobrem este conteúdo: **07** (S06), **08** (S07 + S08), **09** (S09) — pasta `atividades-moodle/`.

Legenda: **[FOLHA]** = vale a pena levar na folha A4 · ⚠️ = pegadinha / erro no slide.

Índice
1. Algoritmos gulosos (S06, cap. 16)
2. Árvore geradora mínima: Kruskal e Prim (S06, cap. 23)
3. Algoritmos de aproximação (S07, cap. 35)
4. Tabelas de espalhamento (S08, cap. 11)
5. Árvores binárias de busca (S09, cap. 12)
6. Árvores rubro-negras (S09, cap. 13)
7. "Tarefa de leitura" do S09: grafos e NP-completude (caps. 22, 24, 25, 26, 34)
8. Tabela geral de complexidades da P2
9. Lista de exercícios (com gabarito no final)

---

# 1. Algoritmos gulosos (S06 · Cormen cap. 16)

## 1.1 Revisão: as três abordagens do problema da moeda
| Abordagem | Resposta | Tempo | Memória |
|---|---|---|---|
| Força bruta | sempre ótima | lento (exponencial) | pouca |
| Programação dinâmica | sempre ótima | rápido (O(V·n)) | mais (tabela) |
| Gulosa | ótima **só em alguns casos** | muito rápido | pouca |

- PD às vezes pode usar memória constante, descartando subproblemas que não serão mais usados.
- Guloso da moeda: pega sempre **a maior moeda ≤ valor restante**.
  - Funciona em sistemas canônicos (1, 5, 10, 25, 50, 100).
  - Falha em {6, 4, 1} para 8: guloso 6+1+1 (3 moedas), ótimo 4+4 (2 moedas).

```c
int moeda_GULOSO(int valor, int* moedas, int n) {   // moedas em ordem decrescente
    if (valor == 0) return 0;
    for (int i = 0; i < n; i++)
        if (moedas[i] <= valor)
            return moeda_GULOSO(valor - moedas[i], moedas, n) + 1;
}
```

**Ideia central do guloso:** a cada passo, fazer a escolha que **parece melhor agora** (ótimo local), sem reconsiderar, esperando chegar ao ótimo global. Só funciona quando dá para **provar** que a escolha local é segura.

## 1.2 Seleção de atividades [FOLHA]
**Problema:** n atividades a1..an disputam um recurso exclusivo (uma sala). Cada aᵢ ocupa o intervalo **meio aberto [sᵢ, fᵢ)**. Duas atividades são **compatíveis** se os intervalos não se sobrepõem: **sᵢ ≥ fⱼ ou sⱼ ≥ fᵢ**.
**Objetivo:** escolher o **maior número** de atividades mutuamente compatíveis.

- Por ser meio aberto, uma atividade **pode começar exatamente quando a outra termina** ([2,5) e [5,8) são compatíveis — Ativ. 07, Q3).

### Exemplo do livro (usado no slide)
| i | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 | 10 | 11 |
|---|---|---|---|---|---|---|---|---|---|---|---|
| sᵢ | 1 | 3 | 0 | 5 | 3 | 5 | 6 | 8 | 8 | 2 | 12 |
| fᵢ | 4 | 5 | 6 | 7 | 9 | 9 | 10 | 11 | 12 | 14 | 16 |

- Já ordenadas por **tempo de término crescente**.
- a1 é incompatível com a2, a3, a5, a10 (todas começam antes de 4).
- Resposta ótima: **{a1, a4, a8, a11}** (4 atividades). {a2, a4, a9, a11} também é ótima.

### Passo 1 — subestrutura ótima (versão PD)
- **Sᵢⱼ** = atividades que começam depois que aᵢ termina e terminam antes que aⱼ comece.
- Se uma solução ótima Aᵢⱼ contém aₖ, sobram **dois** subproblemas: Sᵢₖ e Sₖⱼ.
- Recorrência (c[i,j] = tamanho da solução ótima de Sᵢⱼ):
  - c[i,j] = 0, se Sᵢⱼ = ∅
  - c[i,j] = max_{aₖ ∈ Sᵢⱼ} { c[i,k] + c[k,j] + 1 }, caso contrário
- Daria para resolver com PD (memoização), mas **dá para fazer melhor**.

### Passo 2 — a escolha gulosa
- **Escolher a atividade que termina primeiro** → deixa o recurso livre para o maior número possível de outras.
- Com as atividades ordenadas por fᵢ crescente, a escolha gulosa é **a1**.
- Depois da escolha, sobra **um único subproblema**: Sₖ = atividades que começam depois que aₖ termina.

### Passo 3 — prova de que a escolha gulosa é segura (Teorema 16.1) [FOLHA]
Seja Sₖ não vazio e aₘ a atividade de **menor término** em Sₖ. Então aₘ está em **alguma** solução ótima de Sₖ.
**Prova (troca):**
1. Seja Aₖ uma solução ótima de Sₖ e aⱼ a atividade de Aₖ que termina primeiro.
2. Se aⱼ = aₘ, pronto.
3. Senão, troque: A'ₖ = Aₖ − {aⱼ} ∪ {aₘ}.
   - Continua compatível: fₘ ≤ fⱼ, e todas as outras atividades de Aₖ começam depois de fⱼ ≥ fₘ.
   - Tem o **mesmo tamanho** de Aₖ, logo também é ótima, e contém aₘ. ∎
Esse argumento de **troca** ("trocar uma escolha qualquer pela gulosa sem piorar") é o modelo de prova de qualquer guloso.

### Por que outros critérios falham (Ativ. 07, Q2)
| Critério | Contraexemplo |
|---|---|
| Menor duração | [1,5), [4,7), [6,10): a mais curta [4,7) conflita com as outras duas → guloso pega 1, ótimo pega 2 |
| Menor início | [0,10), [1,2), [3,4): começa em 0 e bloqueia tudo → guloso 1, ótimo 2 |
| Menos conflitos | existe contraexemplo (Ex. 16.1-3) |
| **Menor término** | **sempre ótimo** (Teorema 16.1) |
(Também é ótimo escolher a que **começa por último**, por simetria — Ex. 16.1-2.)

### Passo 4 — algoritmo recursivo
```
RECURSIVE-ACTIVITY-SELECTOR(s, f, k, n)
1 m = k + 1
2 while m ≤ n and s[m] < f[k]        // pula as que começam antes de aₖ terminar
3     m = m + 1
4 if m ≤ n
5     return {aₘ} ∪ RECURSIVE-ACTIVITY-SELECTOR(s, f, m, n)
6 else return ∅
```
- Chamada inicial: RECURSIVE-ACTIVITY-SELECTOR(s, f, 0, n), com atividade fictícia a₀ e f[0] = 0.
- ⚠️ O slide diz "f: arranjo de tempos de início" — é **término**.

### Passo 5 — algoritmo iterativo
```
GREEDY-ACTIVITY-SELECTOR(s, f)
1 n = s.comprimento
2 A = {a1}
3 k = 1                              // última atividade escolhida
4 for m = 2 to n
5     if s[m] ≥ f[k]                 // começa depois (ou quando) a última termina
6         A = A ∪ {aₘ}
7         k = m
8 return A
```
- Tempo: **Θ(n)** se já ordenado por término; **Θ(n lg n)** contando a ordenação.

### Execução no exemplo do livro
f[k]=4 (a1) → a2 (s=3<4) ✗, a3 (0) ✗, **a4 (5≥4) ✓** f=7 → a5 (3) ✗, a6 (5) ✗, a7 (6) ✗, **a8 (8≥7) ✓** f=11 → a9 (8) ✗, a10 (2) ✗, **a11 (12≥11) ✓** → {a1, a4, a8, a11}.

## 1.3 Elementos da estratégia gulosa [FOLHA]
Roteiro completo (como no slide):
1. Determinar a subestrutura ótima do problema.
2. Desenvolver uma solução recursiva.
3. Provar que, fazendo a escolha gulosa, **resta só um subproblema**.
4. Provar que é **sempre seguro** fazer a escolha gulosa.
5. Escrever o algoritmo recursivo.
6. Converter para iterativo.

Roteiro curto (o que se faz na prática):
1. Formular o problema como "faço uma escolha e sobra **um** subproblema".
2. Provar que existe solução ótima que contém a escolha gulosa (**escolha gulosa é segura**).
3. Provar a **subestrutura ótima**: escolha gulosa + solução ótima do subproblema = solução ótima do original.

Duas propriedades-chave:
- **Propriedade de escolha gulosa:** dá para montar uma solução globalmente ótima fazendo escolhas localmente ótimas.
- **Subestrutura ótima:** solução ótima do problema contém soluções ótimas dos subproblemas (também exigida em PD).

### Guloso × PD [FOLHA]
| | Programação dinâmica | Guloso |
|---|---|---|
| Quando escolhe | **depois** de resolver os subproblemas | **antes**, sem olhar os subproblemas |
| Subproblemas por escolha | vários (Sᵢₖ e Sₖⱼ) | **um** (Sₖ) |
| Direção típica | de baixo para cima | de cima para baixo |
| Garantia | sempre ótima (se há subestrutura ótima) | ótima só se a escolha gulosa for provada segura |
| Custo | maior (tabela) | menor |

### Mochila fracionária × mochila 0-1 (cap. 16.2 — exemplo clássico de prova)
- Ladrão com mochila de capacidade W; item i vale vᵢ e pesa wᵢ.
- **0-1:** leva o item inteiro ou não leva → guloso **falha**, precisa de PD (O(nW)).
- **Fracionária:** pode levar fração do item → guloso por **valor/peso** (vᵢ/wᵢ) decrescente é **ótimo**, O(n lg n).
- Exemplo do livro: W = 50; itens (10 kg, R$60), (20 kg, R$100), (30 kg, R$120) → razões 6, 5, 4.
  - Fracionária: item 1 + item 2 + 2/3 do item 3 = 60 + 100 + 80 = **240**.
  - 0-1 com guloso por razão: itens 1 e 2 = 160 (sobram 20 kg, item 3 não cabe). Ótimo 0-1: itens 2 e 3 = **220**.

## 1.4 Códigos de Huffman [FOLHA]
**Objetivo:** comprimir dados (economia típica de 20% a 90%) usando códigos **mais curtos para caracteres mais frequentes**.

### Códigos de comprimento fixo × variável
Exemplo do livro: arquivo de 100.000 caracteres com 6 letras:
| | a | b | c | d | e | f |
|---|---|---|---|---|---|---|
| Frequência (milhares) | 45 | 13 | 12 | 16 | 9 | 5 |
| Comprimento fixo | 000 | 001 | 010 | 011 | 100 | 101 |
| Comprimento variável (Huffman) | 0 | 101 | 100 | 111 | 1101 | 1100 |

- ASCII (8 bits): 8 × 100k = **800.000 bits**.
- Fixo de 3 bits (6 letras precisam de ⌈lg 6⌉ = 3): 3 × 100k = **300.000 bits**.
- Huffman: 1×45 + 3×(13+12+16) + 4×(9+5) = 45 + 123 + 56 = **224.000 bits** → economia de **25%** sobre o fixo.
- ⚠️ No slide aparece "1 × 55k" e total **234k (22%)**. Com a = 45k (valor do livro, e o único que fecha 100k caracteres no total) o certo é **224k (≈25%)**. Se cair na prova, refaça a conta com os números do enunciado.
- Além dos dados codificados é preciso guardar o **mapeamento** (a árvore/tabela).

### Códigos de prefixo [FOLHA]
- **Nenhum código é prefixo de outro** (Ativ. 07, Q5). Por isso a decodificação é **sem ambiguidade**: lê bits até formar um código, emite o caractere, recomeça.
- Ex.: 001011101 = 0 · 0 · 101 · 1101 = **aabe**.
- O código é representado por uma **árvore binária**: 0 = esquerda, 1 = direita; caracteres nas **folhas**; o código de um caractere é o caminho da raiz até a folha.
- Código ótimo ⇒ árvore **cheia** (todo nó interno tem 2 filhos) → |C| folhas e |C| − 1 nós internos.
- **Custo da árvore** (nº de bits): **B(T) = Σ_{c ∈ C} c.freq · d_T(c)** (d_T(c) = profundidade da folha = tamanho do código).
- Atalho [FOLHA]: **B(T) = soma das frequências de todos os nós internos** (cada fusão soma o peso dos dois nós).

### Algoritmo de Huffman (guloso)
```
HUFFMAN(C)
1 n = |C|
2 Q = C                               // fila de prioridade MÍNIMA pela frequência
3 for i = 1 to n − 1
4     alocar novo nó z
5     z.esquerda = x = EXTRACT-MIN(Q)
6     z.direita  = y = EXTRACT-MIN(Q)
7     z.freq = x.freq + y.freq
8     INSERT(Q, z)
9 return EXTRACT-MIN(Q)               // raiz da árvore
```
- **Escolha gulosa:** juntar sempre os **dois nós de menor frequência**.
- n − 1 fusões; com heap binário cada operação é O(lg n) → **O(n lg n)** (BUILD-MIN-HEAP é O(n)).

### Construção no exemplo do livro (bate com a ordem do slide)
1. f:5 + e:9 → **14** (slide: (e, f))
2. c:12 + b:13 → **25** (slide: (b, c))
3. 14 + d:16 → **30** (slide: ((e,f), d))
4. 25 + 30 → **55** (slide: (((e,f), d), (b, c)))
5. a:45 + 55 → **100** (raiz)
Conferência pelo atalho: 14 + 25 + 30 + 55 + 100 = **224** ✓.

### Corretude (ideia)
- **Lema 16.2 (escolha gulosa):** os dois caracteres de menor frequência x e y podem ser **irmãos na maior profundidade** de alguma árvore ótima (prova por troca: trocar x e y com as folhas mais profundas não aumenta o custo).
- **Lema 16.3 (subestrutura ótima):** trocando x e y por um novo caractere z com z.freq = x.freq + y.freq, uma árvore ótima para o alfabeto reduzido vira ótima para o original expandindo z em x e y. B(T) = B(T') + x.freq + y.freq.

### Questões da Ativ. 07 sobre Huffman
- Q4: nós 4, 7, 8, 10 → primeira fusão junta os dois menores: 4 + 7 = **11**.
- Q6: A=1, B=2, C=3, D=4 → fusões 1+2=3; 3+3=6; 4+6=10 → custo = 3 + 6 + 10 = **19**. (Profundidades: A e B 3, C 2, D 1 → 1·3 + 2·3 + 3·2 + 4·1 = 19.)

---

# 2. Árvore geradora mínima — Kruskal e Prim (S06 · Cormen cap. 23)
(Aparece no final do S06 como exemplo de algoritmo guloso e foi cobrado na Ativ. 07.)

## 2.1 Conceitos
- Grafo **não direcionado, conexo e ponderado** G = (V, E), peso w(u, v).
- **Árvore geradora**: subconjunto acíclico de arestas que liga **todos** os vértices → tem **|V| − 1 arestas**.
- **Árvore geradora mínima (MST)**: árvore geradora de **peso total mínimo**. Pode não ser única (é única se todos os pesos forem distintos).

## 2.2 Método genérico (guloso)
- Mantém um conjunto A de arestas que é sempre subconjunto de alguma MST; a cada passo adiciona uma **aresta segura**.
- **Corte** (S, V − S): partição dos vértices. Uma aresta **cruza** o corte se liga os dois lados. O corte **respeita** A se nenhuma aresta de A o cruza.
- **Aresta leve**: a de menor peso que cruza o corte.
- **Teorema 23.1:** se o corte respeita A, a aresta leve que o cruza é **segura** para A. (É a "escolha gulosa segura" das MST.)

## 2.3 Kruskal [FOLHA]
- A é uma **floresta**; a aresta segura é a **de menor peso que liga duas árvores diferentes** da floresta.
```
MST-KRUSKAL(G, w)
1 A = ∅
2 for cada vértice v: MAKE-SET(v)
3 ordenar as arestas em ordem crescente de peso
4 for cada aresta (u, v), nessa ordem
5     if FIND-SET(u) ≠ FIND-SET(v)          // estão em componentes diferentes?
6         A = A ∪ {(u, v)}
7         UNION(u, v)
8 return A
```
- Aresta que liga vértices da **mesma componente** é **descartada** (formaria ciclo) — Ativ. 07, Q12.
- Tempo: **O(E lg E) = O(E lg V)** (dominado pela ordenação; usa conjuntos disjuntos / union-find).

## 2.4 Prim [FOLHA]
- A é **uma única árvore** que cresce a partir de uma raiz r; a aresta segura é a **mais leve que liga a árvore a um vértice ainda fora dela**.
```
MST-PRIM(G, w, r)
1 for cada u ∈ V: u.chave = ∞; u.π = NIL
2 r.chave = 0
3 Q = V                                    // fila de prioridade mínima pela chave
4 while Q ≠ ∅
5     u = EXTRACT-MIN(Q)                   // vértice mais barato de ligar à árvore
6     for cada v adjacente a u
7         if v ∈ Q and w(u, v) < v.chave
8             v.π = u
9             v.chave = w(u, v)            // DECREASE-KEY
```
- Tempo: **O(E lg V)** com heap binário; **O(E + V lg V)** com heap de Fibonacci; O(V²) com vetor simples (bom para grafo denso — é o que o TSP aproximado do S07 usa).

| | Kruskal | Prim |
|---|---|---|
| Estrutura de A | floresta (várias árvores) | uma árvore só |
| Escolha | menor aresta global que não forma ciclo | menor aresta que sai da árvore |
| Estrutura auxiliar | union-find + ordenação | fila de prioridade (heap) |
| Tempo | O(E lg V) | O(E lg V) (heap binário) |

### Questões da Ativ. 07 sobre MST
- **Q7 (Prim a partir de A):** (A,B,2), (A,C,3), (B,C,1), (B,D,4), (C,D,5).
  A → menor saindo de {A}: AB=2 → de {A,B}: BC=1 → de {A,B,C}: BD=4 (CD=5 é pior) → total 2+1+4 = **7**.
- **Q8:** (A,B,4), (A,C,2), (C,B,1), (B,D,5), (C,D,8). Depois de AC, as arestas que saem de {A,C}: AB=4, CB=1, CD=8 → **(C,B) com peso 1**.
- **Q10 (Kruskal):** ordenadas: AB=1 ✓, BC=2 ✓, AC=3 ✗ (ciclo), CD=4 ✓ → total **7**.

---

# 3. Algoritmos de aproximação (S07 · Cormen cap. 35)

## 3.1 Motivação
Muitos problemas importantes são **NP-completos** (não se conhece algoritmo polinomial). Alternativas:
1. Se as entradas reais forem pequenas, um algoritmo exponencial pode ser aceitável.
2. Isolar **casos especiais** que se resolvem em tempo polinomial.
3. Achar soluções **quase ótimas em tempo polinomial** → **algoritmos de aproximação**.

## 3.2 Razão de aproximação [FOLHA]
**ρ(n) = max(C / C*, C* / C) ≥ 1**
- C* = custo da solução ótima, C = custo da solução aproximada, n = tamanho da entrada.
- O **max** faz a mesma fórmula servir para os dois tipos de problema:
  - **Minimização** (0 < C* ≤ C): ρ = C/C* → **C ≤ ρ · C***.
  - **Maximização** (0 < C ≤ C*): ρ = C*/C → **C ≥ C* / ρ**.
- Algoritmo de **ρ(n)-aproximação**: para toda entrada de tamanho n, a razão é no máximo ρ(n).
- ρ = 1 → sempre ótimo. A razão pode ser constante (2-aproximação) ou crescer com n (lg n-aproximação, n²-aproximação).
- Exemplos rápidos: minimização com ρ = 2 e C* = 50 → C ≤ 100. Maximização com ρ = 3 e C* = 90 → C ≥ 30 (Ativ. 08, Q3).
- ⚠️ É garantia de **pior caso**: numa instância específica o algoritmo pode até achar o ótimo.

## 3.3 Esquemas de aproximação [FOLHA]
- Entrada: a instância (tamanho n) **e** um valor **ε > 0**; saída: **(1 + ε)-aproximação**.
- ε menor → solução melhor, porém mais tempo (troca tempo × qualidade).
- **Esquema de tempo polinomial (PTAS):** para cada ε **fixo**, polinomial em n. O tempo pode explodir com 1/ε.
  - Ex.: O(n^(2/ε)): ε = 1 → O(n²); ε = 0,1 → O(n²⁰); ε = 0,01 → O(n²⁰⁰).
- **Esquema de tempo completamente polinomial (FPTAS):** polinomial em **n e em 1/ε**.
  - Ex.: O((1/ε)² n³): ε = 1 → O(n³); ε = 0,1 → O(100 n³); ε = 0,01 → O(10.000 n³).
- Todo FPTAS é PTAS; nem todo PTAS é FPTAS.

## 3.4 Cobertura de vértices (Vertex Cover) [FOLHA]
- **Cobertura de vértices** de G = (V, E): V' ⊆ V tal que **toda aresta (u, v) tem u ∈ V' ou v ∈ V'** (pelo menos uma ponta na cobertura).
- Problema (NP-completo): achar a cobertura de **tamanho mínimo**.

```
APPROX-VERTEX-COVER(G)
1 C = ∅
2 E' = G.E
3 while E' ≠ ∅
4     seja (u, v) uma aresta arbitrária de E'
5     C = C ∪ {u, v}
6     remover de E' todas as arestas incidentes em u ou em v
7 return C
```
- **Tempo O(V + E)** (com lista de adjacências): cada aresta é escolhida/removida uma vez; cada vértice entra em C uma vez (C com inserção O(1), ex.: set).
- **Prova da 2-aproximação:**
  1. Seja A o conjunto das arestas escolhidas na linha 4.
  2. Nenhuma delas compartilha vértice (ao escolher uma, as vizinhas são removidas) → A é um **emparelhamento**.
  3. Qualquer cobertura, inclusive a ótima C*, precisa de **pelo menos um** vértice de cada aresta de A → **|C*| ≥ |A|** (limite inferior).
  4. O algoritmo coloca **dois** vértices por aresta escolhida → **|C| = 2|A|**.
  5. Logo **|C| = 2|A| ≤ 2|C*|**. ∎
- Exemplo do livro (figura do slide): escolhe (b,c), (e,f), (d,g) → C = {b, c, d, e, f, g} (6 vértices); ótimo C* = {b, d, e} (3) → razão 2 exatamente.

## 3.5 Caixeiro-viajante (TSP) com desigualdade triangular [FOLHA]
- Grafo completo, custo c(u, v) ≥ 0; achar **ciclo hamiltoniano** (passa por todos os vértices uma vez e volta) de custo mínimo. NP-completo.
- **Desigualdade triangular:** c(u, w) ≤ c(u, v) + c(v, w) → ir direto nunca é mais caro que passar por um ponto intermediário ("eliminar uma parada nunca aumenta o custo").

```
APPROX-TSP-TOUR(G, c)
1 escolher um vértice r como raiz
2 T = MST-PRIM(G, c, r)                // árvore geradora mínima
3 H = lista dos vértices em PRÉ-ORDEM na árvore T
4 return o ciclo hamiltoniano H
```
- **Tempo O(V²)** (Prim simples em grafo completo; com heap O(E lg V) e E = Θ(V²)).
- **Prova da 2-aproximação** (cadeia de desigualdades) [FOLHA]:
  1. **c(T) ≤ c(H*)**: tirando uma aresta do ciclo ótimo H* sobra uma árvore geradora; a MST é a mais barata delas.
  2. **Passeio completo W**: percorre cada aresta de T **duas vezes** (ida e volta) → **c(W) = 2c(T) ≤ 2c(H*)**.
  3. W repete vértices; pela **desigualdade triangular**, pular os repetidos (atalho) não aumenta o custo → o ciclo H (pré-ordem) tem **c(H) ≤ c(W)**.
  4. Logo **c(H) ≤ c(W) = 2c(T) ≤ 2c(H*)**. ∎
- Sem a desigualdade triangular: **não existe** aproximação com razão constante, a menos que P = NP (Teorema 35.3).
- Ordem dos símbolos: c(H) = aproximado, c(H*) = ótimo, c(W) = passeio completo, c(T) = MST.

## 3.6 Outros algoritmos citados
- **Cobertura de conjuntos (Set Cover):** universo X e uma família F de subconjuntos (um elemento pode estar em vários); achar o **menor número de subconjuntos** que cobre X.
  - Guloso: escolhe sempre o subconjunto que cobre **mais elementos ainda descobertos**.
  - Razão **H(max|S|) ≤ ln|X| + 1** (razão logarítmica, não constante).
  - Exemplo: X = {1..6}, F = {S1={1,2,3}, S2={2,4}, S3={3,4,5,6}, S4={1,5}, S5={6}}: guloso pega S3 (4 novos), depois S1 (cobre 1, 2) → 2 conjuntos.
- **Soma de subconjuntos (Subset Sum):** existe subconjunto com soma exatamente t? Versão de otimização tem **FPTAS** (1 + ε)-aproximação.
- (No livro também: MAX-3-CNF aleatorizado (razão 8/7), cobertura de vértices ponderada por programação linear (2-aproximação).)

---

# 4. Tabelas de espalhamento (S08 · Cormen cap. 11)

## 4.1 Dicionários e endereçamento direto
- Objetivo: conjunto dinâmico com **INSERT, SEARCH, DELETE** pela chave.
- **Endereçamento direto:** universo U = {0, 1, ..., m − 1}; tabela T[0..m−1], chave k guardada em T[k].
  - Todas as operações **Θ(1)**.
  - Problema: se |U| é grande, a tabela fica impraticável (e desperdiça espaço quando o nº de chaves usadas é pequeno).

## 4.2 Tabela de espalhamento (hash) [FOLHA]
- Guarda a chave k na posição **h(k)**, com **h: U → {0, ..., m − 1}** (m ≪ |U|).
- **Colisão:** duas chaves com o mesmo h(k). Inevitável, porque |U| > m.
- Busca: **pior caso Θ(n)**; **caso médio Θ(1)** sob hipóteses razoáveis.
- **Hashing uniforme simples:** cada chave tem a mesma chance de cair em qualquer das m posições, independentemente das outras.
- **Fator de carga α = n / m** (nº de elementos / nº de posições).

## 4.3 Resolução por encadeamento [FOLHA]
- Cada posição T[j] guarda uma **lista ligada** com todas as chaves que caem em j.
- Operações:
  - INSERT: insere no **início** da lista T[h(x.chave)] → **O(1)** pior caso.
  - SEARCH: busca na lista T[h(k)] → proporcional ao tamanho da lista.
  - DELETE: **O(1)** se a lista for **duplamente** ligada e você já tiver o ponteiro do elemento.
- Análise (hashing uniforme simples):
  - Lista média com **α** elementos.
  - Busca **sem sucesso**: Θ(1 + α). Busca **com sucesso**: Θ(1 + α) (≈ 1 + α/2).
  - Se n = O(m) → α = O(1) → **todas as operações O(1) em média**.
  - Pior caso: todas as chaves na mesma lista → Θ(n) + custo de calcular h.
- Com encadeamento α **pode ser > 1**.

## 4.4 Funções hash [FOLHA]
- **Método da divisão:** **h(k) = k mod m**.
  - Rápido. Evitar m = 2^p (só usaria os p bits menos significativos). Boa escolha: **m primo** não muito perto de potência de 2.
  - Ex.: n = 2000 chaves, aceitando ~3 por lista → m = 701 (primo perto de 2000/3).
- **Método da multiplicação:** **h(k) = ⌊m · (k·A mod 1)⌋**, 0 < A < 1.
  - "k·A mod 1" = **parte fracionária** de k·A.
  - Valor de m não é crítico (pode ser potência de 2). Knuth sugere **A ≈ (√5 − 1)/2 ≈ 0,6180339887**.
  - Ex. do livro: k = 123456, m = 10000, A = 0,6180339887 → k·A = 76300,0041151... → fração 0,0041151 → ×10000 = 41,15 → **h(k) = 41**.
- **Hashing universal** (livro): escolher h **aleatoriamente** de uma família universal → nenhuma entrada específica força o pior caso; colisão entre duas chaves com probabilidade ≤ 1/m. Ex.: h_ab(k) = ((ak + b) mod p) mod m.

## 4.5 Endereçamento aberto [FOLHA]
- Todos os elementos ficam **dentro da própria tabela** (sem listas) → **α ≤ 1** (a tabela pode encher).
- Em colisão, segue uma **sequência de sondagem** h(k, 0), h(k, 1), ..., h(k, m − 1), que deve ser uma **permutação** de 0..m−1 (todas as posições são tentadas).
- INSERT: sonda até achar posição vazia. SEARCH: sonda até achar a chave ou uma posição **vazia** (aí a chave não existe).
- DELETE é delicado: não dá para simplesmente esvaziar (quebraria buscas de chaves inseridas depois); marca-se como **DELETED** (insert pode reusar, search continua passando).

### Três tipos de sondagem (h' = função hash auxiliar comum, ex.: k mod m)
| Sondagem | Fórmula | Característica |
|---|---|---|
| **Linear** | h(k, i) = (h'(k) + i) mod m | tenta h', h'+1, h'+2... · sofre **agrupamento primário** (longas sequências ocupadas) · só m sequências distintas |
| **Quadrática** | h(k, i) = (h'(k) + c1·i + c2·i²) mod m | pulos crescentes · **agrupamento secundário** (mesma posição inicial → mesma sequência) · c1, c2, m precisam ser escolhidos para cobrir a tabela · m sequências |
| **Hash duplo** | h(k, i) = (h1(k) + i·h2(k)) mod m | o salto depende da chave · **melhor** distribuição · Θ(m²) sequências |
- Hash duplo: h1(k) = k mod m; **h2(k) = 1 + (k mod m')**, com m' ligeiramente menor que m (ex.: m' = m − 1). h2(k) deve ser **primo com m** (m primo, ou m potência de 2 e h2 sempre ímpar) para cobrir a tabela toda.
- Exemplo do slide: m = 13, h1(k) = k mod 13, h2(k) = 1 + (k mod 11), inserir k = 14: h1 = 1, h2 = 4 → sequência **1, 5, 9, 13 mod 13 = 0, ...**
- **Nas atividades (Ativ. 08) a quadrática usou c1 = 0, c2 = 1:** h(k, i) = (h'(k) + i²) mod m → pulos 0, 1, 4, 9, 16...

### Análise do endereçamento aberto (hashing uniforme, α < 1) [FOLHA]
- Busca **sem sucesso** (e inserção): nº esperado de sondagens **≤ 1 / (1 − α)**.
- Busca **com sucesso**: **≤ (1/α) · ln(1 / (1 − α))**.
- Ex.: α = 0,5 → ≤ 2 sondagens (sem sucesso) e ≤ 1,39 (com sucesso). α = 0,9 → ≤ 10 e ≤ 2,56.
- Interpretação: 1/(1−α) = 1 + α + α² + ... (1ª sondagem sempre; 2ª com prob. ≈ α; 3ª com ≈ α²...).

### Roteiro para questões de sondagem [FOLHA]
1. Calcule h'(k) (ou h1 e h2).
2. Escreva a fórmula para i = 0, 1, 2, ...
3. Pare na **primeira posição livre**. Posições que a fórmula não visita **não importam** (pegadinha recorrente).

---

# 5. Árvores binárias de busca — ABB (S09 · Cormen cap. 12)

## 5.1 Definição e propriedade [FOLHA]
- Cada nó x tem: **chave**, **esquerda**, **direita**, **p** (pai). Raiz tem p = NIL.
- **Propriedade de ABB:** para todo nó x:
  - y na subárvore **esquerda** de x → y.chave ≤ x.chave
  - y na subárvore **direita** de x → y.chave ≥ x.chave
  (slide: "esquerda menor, direita maior ou igual").
- Todas as operações de conjunto dinâmico (busca, mínimo, máximo, predecessor, sucessor, inserção, remoção) custam **O(h)**, h = altura.
  - Árvore completa/balanceada: h = Θ(lg n) → O(lg n).
  - Árvore **degenerada** (inserção em ordem crescente, como 1, 2, 3, 4, 5 → vira "lista"): h = n − 1 → O(n).
  - ABB construída aleatoriamente: altura esperada **O(lg n)** (Teorema 12.4).

## 5.2 Percursos
```
INORDER-TREE-WALK(x)               // em ordem: esquerda, raiz, direita
1 if x ≠ NIL
2     INORDER-TREE-WALK(x.esquerda)
3     imprimir x.chave
4     INORDER-TREE-WALK(x.direita)
```
- Em ordem em ABB imprime as chaves **em ordem crescente** [FOLHA]. Tempo **Θ(n)** (Teorema 12.1: T(n) = T(k) + T(n−k−1) + d → Θ(n)).
- Pré-ordem: raiz, esquerda, direita (usado no TSP aproximado). Pós-ordem: esquerda, direita, raiz.

## 5.3 Busca
```
TREE-SEARCH(x, k)                  // recursiva
1 if x == NIL or k == x.chave
2     return x
3 if k < x.chave
4     return TREE-SEARCH(x.esquerda, k)
5 else return TREE-SEARCH(x.direita, k)

ITERATIVE-TREE-SEARCH(x, k)
1 while x ≠ NIL and k ≠ x.chave
2     if k < x.chave: x = x.esquerda
3     else: x = x.direita
4 return x
```
- Os nós visitados formam um caminho descendente → **O(h)**.
- **Verificar se uma sequência de busca é possível** (Ativ. 09, Q3) [FOLHA]: cada nó visitado vira **teto** (se a chave buscada é menor e a busca vai à esquerda) ou **piso** (se é maior e vai à direita). Todo nó seguinte precisa estar **entre o piso e o teto atuais**.

## 5.4 Mínimo e máximo
```
TREE-MINIMUM(x)                    TREE-MAXIMUM(x)
1 while x.esquerda ≠ NIL           1 while x.direita ≠ NIL
2     x = x.esquerda               2     x = x.direita
3 return x                         3 return x
```
- Mínimo = nó **mais à esquerda**; máximo = nó **mais à direita**. O(h).

## 5.5 Sucessor e predecessor [FOLHA]
```
TREE-SUCCESSOR(x)
1 if x.direita ≠ NIL
2     return TREE-MINIMUM(x.direita)        // caso 1
3 y = x.p
4 while y ≠ NIL and x == y.direita          // caso 2: sobe enquanto vier pela direita
5     x = y
6     y = y.p
7 return y
```
- **Caso 1:** x tem subárvore direita → sucessor = **menor da subárvore direita**.
- **Caso 2:** não tem → sucessor = **ancestral mais baixo de x cujo filho esquerdo também é ancestral de x** (sobe até chegar por um filho **esquerdo**). Se nunca acontecer, x é o máximo → NIL.
- **Predecessor:** simétrico (maior da subárvore esquerda; ou sobe até chegar por um filho **direito**).
- Tempo O(h). Não precisa comparar chaves: usa só a estrutura.
- Implementação em C testada: `atividades-moodle/at09-q1-sucessor.c` (precisa do ponteiro **p** preenchido no insert).

## 5.6 Inserção
```
TREE-INSERT(T, z)
1 y = NIL                    // pai do nó atual
2 x = T.raiz
3 while x ≠ NIL              // desce como numa busca
4     y = x
5     if z.chave < x.chave: x = x.esquerda
6     else: x = x.direita
7 z.p = y
8 if y == NIL: T.raiz = z                    // árvore vazia
9 elseif z.chave < y.chave: y.esquerda = z
10 else: y.direita = z
```
- O novo nó sempre vira **folha**. O(h).
- Ex.: inserir 8, 3, 10 e depois 6 → 6 < 8 vai à esquerda (3), 6 > 3 → **filho direito do 3**.

## 5.7 Remoção (com TRANSPLANT) [FOLHA]
```
TRANSPLANT(T, u, v)          // substitui a subárvore de u pela de v
1 if u.p == NIL: T.raiz = v
2 elseif u == u.p.esquerda: u.p.esquerda = v
3 else: u.p.direita = v
4 if v ≠ NIL: v.p = u.p

TREE-DELETE(T, z)
1 if z.esquerda == NIL
2     TRANSPLANT(T, z, z.direita)                 // (a) sem filho esquerdo
3 elseif z.direita == NIL
4     TRANSPLANT(T, z, z.esquerda)                // (b) sem filho direito
5 else y = TREE-MINIMUM(z.direita)                // y = sucessor de z
6     if y.p ≠ z                                  // (d) y está mais fundo
7         TRANSPLANT(T, y, y.direita)
8         y.direita = z.direita
9         y.direita.p = y
10    TRANSPLANT(T, z, y)                         // (c) y sobe para o lugar de z
11    y.esquerda = z.esquerda
12    y.esquerda.p = y
```
Casos:
- **(a)** z sem filho esquerdo → sobe o filho direito (pode ser NIL, ou seja, z era folha).
- **(b)** z sem filho direito → sobe o filho esquerdo.
- **Dois filhos:** o substituto é o **sucessor y** = **menor da subárvore DIREITA** de z. y **não tem filho esquerdo**.
  - **(c)** y é filho direito de z → y sobe direto e herda o filho esquerdo de z.
  - **(d)** y está mais fundo → primeiro y é trocado pelo seu filho direito, depois y assume o lugar de z com os dois filhos de z.
- ⚠️ O slide diz "o MENOR valor da sub-árvore à **esquerda** de z" — o certo é **à direita** (o menor da esquerda não faria sentido; o equivalente seria o **maior** da esquerda = predecessor). Use o sucessor, como no livro.
- Tempo O(h).

---

# 6. Árvores rubro-negras (S09 · Cormen cap. 13)

## 6.1 Motivação
ABB comum pode degenerar (altura n). Rubro-negra é uma ABB com **um bit extra de cor** por nó, com regras que garantem **balanceamento aproximado** → altura **O(lg n)** → todas as operações em **O(lg n) no pior caso**.

## 6.2 As 5 propriedades [FOLHA]
1. Todo nó é **vermelho** ou **preto**.
2. A **raiz é preta**.
3. Toda folha (**NIL**) é preta.
4. Se um nó é **vermelho**, **os dois filhos são pretos** → **nunca dois vermelhos seguidos**.
5. Para cada nó, **todos os caminhos** dele até as folhas NIL descendentes têm o **mesmo número de nós pretos**.
- Implementação usa uma **sentinela T.nil** (preta) no lugar de todos os NIL e como pai da raiz.
- **Altura negra bh(x):** nº de nós pretos num caminho de x (sem contar x) até uma folha. Bem definida pela propriedade 5.

O que é **permitido** e **proibido** (Ativ. 09, Q18):
| Situação | Pode? |
|---|---|
| Vermelho com filho(s) preto(s) | sim |
| Preto com filho vermelho | sim |
| Preto com filho preto | sim |
| **Vermelho com filho vermelho** | **NÃO** (prop. 4) |
| Raiz vermelha | **NÃO** (prop. 2) |
| Caminhos com nº diferente de pretos | **NÃO** (prop. 5) |

## 6.3 Altura (Lema 13.1) [FOLHA]
**Uma rubro-negra com n nós internos tem altura h ≤ 2 lg(n + 1)** → **h = O(lg n)**.
Ideia da prova:
1. Por indução, a subárvore de qualquer x tem **pelo menos 2^bh(x) − 1** nós internos.
2. Pela propriedade 4, pelo menos **metade** dos nós de qualquer caminho raiz → folha são pretos → bh(raiz) ≥ h/2.
3. n ≥ 2^(h/2) − 1 → h ≤ 2 lg(n + 1).
Consequência: **o caminho mais longo da raiz até uma folha é no máximo o dobro do mais curto** (o mais curto só tem pretos; o mais longo alterna vermelho/preto).
- Ex.: n = 1000 → h ≤ 2 lg 1001 ≈ 19,9 → h ≤ 19.

## 6.4 Rubro-negra × AVL [FOLHA]
| | AVL | Rubro-negra |
|---|---|---|
| Regra | em todo nó, \|altura(esq) − altura(dir)\| ≤ 1 | as 5 propriedades de cor |
| Balanceamento | **rígido** (h ≤ ~1,44 lg n) | **aproximado** (h ≤ 2 lg(n+1)) |
| Busca | um pouco mais rápida | um pouco mais lenta |
| Inserção/remoção | mais rotações | **menos rotações** (≤ 2 na inserção, ≤ 3 na remoção) |
| Uso típico | muitas buscas | muitas atualizações (ex.: std::map do C++, TreeMap do Java) |
- Ambas garantem **O(lg n)**. O slide deixa como tarefa "ler sobre AVL".
- Rubro-negra **não** exige folhas no mesmo nível nem nós com exatamente dois filhos.

## 6.5 Rotações [FOLHA]
- Operação local que **muda a estrutura sem quebrar a propriedade de ABB**. Custo **O(1)** (só troca ponteiros).
```
LEFT-ROTATE(T, x)            // y = x.direita sobe; x vira filho esquerdo de y
1 y = x.direita
2 x.direita = y.esquerda             // subárvore β passa para x
3 if y.esquerda ≠ T.nil: y.esquerda.p = x
4 y.p = x.p
5 if x.p == T.nil: T.raiz = y
6 elseif x == x.p.esquerda: x.p.esquerda = y
7 else: x.p.direita = y
8 y.esquerda = x
9 x.p = y
```
```
        x                          y
       / \     LEFT-ROTATE(x)     / \
      α   y    ------------->    x   γ
         / \   <-------------   / \
        β   γ  RIGHT-ROTATE(y) α   β
```
- Em ordem antes e depois: α x β y γ (a ordem não muda).

## 6.6 Inserção [FOLHA]
1. Insere como numa ABB (usando T.nil).
2. Pinta o novo nó z de **vermelho** (não altera a altura negra → prop. 5 continua valendo).
3. Corrige com **RB-INSERT-FIXUP** (recoloração + rotações).
- Propriedades que podem quebrar: **2** (se z virou a raiz) e **4** (se o pai de z for vermelho). As demais se mantêm.

RB-INSERT-FIXUP: enquanto o pai de z for vermelho (seja "tio" o irmão do pai):
| Caso | Situação | Ação |
|---|---|---|
| 1 | tio **vermelho** | pinta pai e tio de **preto**, avô de **vermelho**; z = avô (o problema sobe) |
| 2 | tio **preto** e z é filho "de dentro" (direito de pai esquerdo, ou vice-versa) | rotação no pai → vira caso 3 |
| 3 | tio **preto** e z é filho "de fora" (esquerdo de pai esquerdo, ou direito de pai direito) | pinta pai de preto, avô de vermelho; rotação no avô |
Ao final: **raiz = preta**.
- Tempo **O(lg n)**; no máximo **2 rotações** (caso 1 só recolore e pode subir O(lg n) vezes).

### Exemplo: inserir 10, 20, 30 numa rubro-negra vazia
1. 10 vira raiz → pinta de **preto**.
2. 20 entra como filho direito, **vermelho** (pai preto, nada a corrigir).
3. 30 entra como filho direito de 20, **vermelho** → pai (20) vermelho, tio (esquerdo de 10) = NIL **preto**, z é filho "de fora" → **caso 3**: 20 vira preto, 10 vira vermelho, LEFT-ROTATE(10).
   Resultado: **20 (preto)** na raiz, **10 e 30 vermelhos** como filhos.
4. Se inserir 15 depois: entra como filho direito de 10 (vermelho), pai 10 vermelho, tio 30 **vermelho** → **caso 1**: 10 e 30 viram pretos, 20 vira vermelho → 20 é a raiz → pinta de **preto**. Resultado: 20 (P), 10 (P) com filho direito 15 (V), 30 (P).

## 6.7 Remoção (só a ideia)
- Como TREE-DELETE (com RB-TRANSPLANT), mas se o nó removido/movido era **preto**, um caminho perde um preto → RB-DELETE-FIXUP com 4 casos (irmão vermelho; irmão preto com filhos pretos; irmão preto com filho "de dentro" vermelho; irmão preto com filho "de fora" vermelho).
- **O(lg n)**, no máximo **3 rotações**.

---

# 7. Tarefa de leitura do S09: grafos e NP-completude
O último slide do S09 manda estudar os caps. **22, 24, 25, 26 e 34**. Não houve aula/slide específico, mas é bom saber o essencial (caso caia algo conceitual):

## Cap. 22 — Algoritmos elementares em grafos
- Representações: **lista de adjacências** (espaço Θ(V + E), boa para grafo esparso) × **matriz de adjacências** (Θ(V²), teste de aresta em O(1), boa para grafo denso).
- **BFS (busca em largura):** usa **fila**; explora por camadas; calcula **menor nº de arestas** da fonte a cada vértice (grafo não ponderado). **O(V + E)**.
- **DFS (busca em profundidade):** usa **pilha/recursão**; tempos de descoberta d e término f; classifica arestas (árvore, retorno, avanço, cruzamento); aresta de retorno ⇔ há ciclo. **Θ(V + E)**.
- **Ordenação topológica** (DAG): ordenar os vértices por f **decrescente** da DFS. Θ(V + E).
- **Componentes fortemente conexas:** DFS em G, DFS em Gᵀ por ordem de f decrescente. Θ(V + E).

## Cap. 24 — Caminhos mínimos de fonte única
- **Relaxamento** de (u, v): se v.d > u.d + w(u, v), então v.d = u.d + w(u, v) e v.π = u.
- Ciclo de peso negativo alcançável → caminho mínimo não definido.
- **Bellman-Ford:** relaxa todas as arestas |V| − 1 vezes; aceita pesos negativos e **detecta ciclo negativo**. **O(VE)**.
- **DAG:** relaxar na ordem topológica. **Θ(V + E)**.
- **Dijkstra:** pesos **não negativos**; guloso: extrai sempre o vértice de menor d (fila de prioridade mínima). **O((V + E) lg V)** com heap binário, **O(V lg V + E)** com heap de Fibonacci.

## Cap. 25 — Caminhos mínimos entre todos os pares
- **Floyd-Warshall:** programação dinâmica sobre vértices intermediários: d_ij^(k) = min(d_ij^(k−1), d_ik^(k−1) + d_kj^(k−1)). **Θ(V³)**. Aceita pesos negativos (sem ciclo negativo).
- **Johnson** (grafo esparso): repondera com Bellman-Ford e roda Dijkstra de cada vértice. O(V² lg V + VE).

## Cap. 26 — Fluxo máximo
- Rede com capacidades, fonte s, sorvedouro t. **Ford-Fulkerson:** enquanto houver **caminho aumentante** na rede residual, aumenta o fluxo. **Edmonds-Karp** (caminho aumentante por BFS): **O(VE²)**.
- **Teorema fluxo máximo / corte mínimo:** valor do fluxo máximo = capacidade do corte mínimo.

## Cap. 34 — NP-completude
- **P:** resolvíveis em tempo polinomial. **NP:** soluções **verificáveis** em tempo polinomial. P ⊆ NP; P = NP é problema em aberto.
- **NP-difícil:** todo problema de NP se reduz a ele. **NP-completo:** está em NP **e** é NP-difícil.
- **Redução polinomial** A ≤p B: transformar instâncias de A em instâncias de B em tempo polinomial. Se B ∈ P, então A ∈ P. Para provar que B é NP-completo: mostrar B ∈ NP e reduzir um NP-completo conhecido a B.
- Exemplos NP-completos: SAT, 3-SAT, clique, **cobertura de vértices**, ciclo hamiltoniano, **caixeiro-viajante (decisão)**, soma de subconjuntos.
- Ligação com o S07: é por esses problemas serem NP-completos que se usam algoritmos de aproximação.

---

# 8. Tabela geral de complexidades da P2 [FOLHA]
| Algoritmo / operação | Tempo | Observação |
|---|---|---|
| Seleção de atividades (gulosa) | Θ(n) ordenado · Θ(n lg n) com ordenação | escolhe menor término |
| Seleção de atividades (PD) | Θ(n³) | possível, mas desnecessária |
| Huffman | O(n lg n) | heap mínimo, n − 1 fusões |
| Mochila fracionária (gulosa) | O(n lg n) | ótima |
| Mochila 0-1 (PD) | O(nW) | guloso falha |
| Kruskal | O(E lg V) | union-find |
| Prim | O(E lg V) heap binário · O(E + V lg V) Fibonacci · O(V²) vetor | |
| APPROX-VERTEX-COVER | O(V + E) | 2-aproximação |
| APPROX-TSP-TOUR | O(V²) | 2-aproximação com desigualdade triangular |
| Set Cover guloso | polinomial | (ln\|X\| + 1)-aproximação |
| Endereçamento direto | Θ(1) todas | memória Θ(\|U\|) |
| Hash com encadeamento | insert O(1); search/delete Θ(1 + α) médio, Θ(n) pior | |
| Endereçamento aberto | sem sucesso ≤ 1/(1−α); com sucesso ≤ (1/α) ln(1/(1−α)) | α < 1 |
| ABB: busca, mín, máx, sucessor, predecessor, inserção, remoção | O(h) | h = Θ(lg n) balanceada, Θ(n) degenerada |
| ABB: percurso em ordem | Θ(n) | ordem crescente |
| Rubro-negra: todas as operações | O(lg n) pior caso | h ≤ 2 lg(n+1) |
| Rotação | O(1) | |
| BFS / DFS / ordenação topológica | Θ(V + E) | |
| Bellman-Ford | O(VE) | pesos negativos |
| Dijkstra | O((V + E) lg V) | pesos ≥ 0 |
| Floyd-Warshall | Θ(V³) | todos os pares |
| Edmonds-Karp | O(VE²) | fluxo máximo |

---

# 9. Lista de exercícios
Resolva sozinho e confira no **gabarito (seção 10)**. Os do tipo "calcule" são os mais prováveis em prova.

## Gulosos (S06)
**E1.** Atividades (início, término): (1,3), (2,5), (4,7), (1,8), (5,9), (8,10), (9,11), (11,14), (13,16). Aplique o GREEDY-ACTIVITY-SELECTOR. Quais são escolhidas e quantas são?

**E2.** Mostre com um exemplo de 3 atividades que o critério "escolher a de **menor duração**" não é ótimo.

**E3.** Por que, na seleção de atividades, [3,6) e [6,9) são compatíveis, mas [3,6) e [5,9) não?

**E4.** Construa a árvore de Huffman para A=2, B=3, C=5, D=7, E=10. (a) Quais fusões acontecem, em ordem? (b) Qual é o custo total B(T)? (c) Quantos bits um código de comprimento fixo usaria para os 27 caracteres?

**E5.** Com o código a=0, b=101, c=100, d=111, e=1101, f=1100, decodifique **1001010111** e **1100011010**.

**E6.** O código {a=0, b=01, c=11} é um código de prefixo? Por quê? O que acontece ao decodificar "011"?

**E7.** Mochila de capacidade W = 10. Itens (peso, valor): 1=(5,10), 2=(4,40), 3=(6,30), 4=(3,50). (a) Valor ótimo da versão **fracionária**. (b) Valor ótimo da versão **0-1**.

**E8.** Explique com suas palavras a diferença entre "propriedade de escolha gulosa" e "subestrutura ótima". Qual das duas a PD também exige?

**E9.** Grafo: (A,B,4), (A,C,1), (B,C,2), (B,D,5), (C,D,8), (D,E,3), (C,E,9). (a) Execute Kruskal: em que ordem as arestas entram e qual é o peso total? (b) Execute Prim a partir de A: em que ordem as arestas entram?

**E10.** No Kruskal do E9, qual aresta é descartada primeiro e por quê?

## Aproximação (S07)
**E11.** Um algoritmo de minimização tem razão 1,5. O ótimo vale 40. Qual o maior custo que ele pode devolver? E se fosse maximização com razão 2 e o algoritmo devolvesse 35, qual o maior valor possível do ótimo?

**E12.** Caminho a–b–c–d–e (arestas ab, bc, cd, de). Rode APPROX-VERTEX-COVER escolhendo primeiro a aresta **bc**. Qual cobertura sai? Qual é a ótima? Qual a razão obtida?

**E13.** Na prova da 2-aproximação do vertex cover, por que |C*| ≥ |A|? O que garante que as arestas de A não compartilham vértices?

**E14.** Escreva a cadeia de desigualdades da prova do APPROX-TSP-TOUR e diga em qual passo a desigualdade triangular é usada.

**E15.** Um esquema roda em O(n^(1/ε)). Ele é PTAS? É FPTAS? E um que roda em O(n² / ε³)?

**E16.** No Set Cover com X = {1,...,6} e F = {S1={1,2,3}, S2={2,4}, S3={3,4,5,6}, S4={1,5}, S5={6}}, quais conjuntos o guloso escolhe?

## Hashing (S08)
**E17.** Encadeamento com m = 9 e h(k) = k mod 9. Insira 5, 28, 19, 15, 20, 33, 12, 17, 10 (inserção no início da lista). Mostre o conteúdo de cada posição.

**E18.** Tabela m = 11, h'(k) = k mod 11. Insira, nesta ordem, 10, 22, 31, 4, 15, 28, 17, 88, 59 com: (a) sondagem **linear**; (b) **hash duplo** com h2(k) = 1 + (k mod 10). Mostre a tabela final.

**E19.** (Desafio) Mesma entrada do E18 com sondagem **quadrática** h(k,i) = (h'(k) + i + 3i²) mod 11.

**E20.** Método da multiplicação: k = 123456, m = 10000, A = 0,6180339887. Calcule h(k).

**E21.** Endereçamento aberto com α = 0,75. Qual o limite do nº esperado de sondagens numa busca **sem sucesso**? E **com sucesso**?

**E22.** Por que não se pode simplesmente apagar (deixar vazia) uma posição no endereçamento aberto? Como se resolve?

**E23.** Hash duplo com m = 13, h1(k) = k mod 13, h2(k) = 1 + (k mod 11). Qual a sequência de sondagem (as 4 primeiras posições) da chave 27?

## ABB (S09)
**E24.** Insira, nesta ordem, 15, 6, 18, 3, 7, 17, 20, 2, 4, 13, 9 numa ABB vazia. (a) Desenhe a árvore. (b) Percurso em ordem. (c) Altura. (d) Sucessor de 15, de 13 e de 20. (e) Predecessor de 6 e de 17.

**E25.** Na árvore do E24, remova o **6**. Qual caso do TREE-DELETE se aplica? Como fica a subárvore?

**E26.** Na árvore original do E24, remova o **15** (raiz). Quem o substitui e qual caso se aplica?

**E27.** A sequência 50, 30, 45, 35, 40, 38 pode ser a sequência de nós visitados numa busca pela chave 38? E 50, 30, 45, 47, 40, 38?

**E28.** Qual a altura de uma ABB após inserir 1, 2, ..., n em ordem? Qual o custo de uma busca nela?

## Rubro-negra (S09)
**E29.** Verdadeiro ou falso:
(a) Um nó preto pode ter dois filhos vermelhos.
(b) A raiz pode ser vermelha se a árvore tiver só um nó.
(c) Todo caminho da raiz até uma folha tem o mesmo número **total** de nós.
(d) Uma rubro-negra com n nós tem altura O(lg n).
(e) A rotação pode quebrar a propriedade de ABB.
(f) O nó recém-inserido é pintado de preto.

**E30.** Insira 10, 20, 30, 15 numa rubro-negra vazia. Mostre a árvore e as cores depois de cada inserção e diga qual caso do fixup foi usado.

**E31.** Qual é o limite superior da altura de uma rubro-negra com 1000 nós internos?

**E32.** Cite uma vantagem da rubro-negra sobre a AVL e uma da AVL sobre a rubro-negra.

## Mistura
**E33.** Associe: (1) Huffman, (2) Prim, (3) Dijkstra, (4) seleção de atividades, (5) Kruskal — com a escolha gulosa: (a) menor término; (b) menor aresta que não forma ciclo; (c) dois nós de menor frequência; (d) menor aresta saindo da árvore; (e) vértice de menor distância provisória.

**E34.** Por que o TSP aproximado usa uma MST e não outra árvore geradora qualquer?

---

# 10. Gabarito

**E1.** Ordenadas por término (já estão). Escolhe (1,3) → próxima com início ≥ 3: (4,7) → início ≥ 7: (8,10) → início ≥ 10: (11,14) → (13,16) começa antes de 14 ✗. **4 atividades: (1,3), (4,7), (8,10), (11,14).**

**E2.** [1,5), [4,7), [6,10): a mais curta é [4,7) (duração 3), que conflita com as outras duas → guloso escolhe 1. Ótimo: [1,5) e [6,10) → 2.

**E3.** Intervalos meio abertos: [3,6) termina "imediatamente antes" de 6, então [6,9) pode começar em 6 (s = 6 ≥ f = 6). Já [5,9) começa em 5 < 6 → sobreposição.

**E4.** (a) 2+3 = 5; depois {5(C), 5(AB), 7, 10}: 5+5 = 10; depois {7, 10, 10}: 7+10 = 17; depois {10, 17}: 10+17 = 27. (b) B(T) = 5 + 10 + 17 + 27 = **59** (empates podem gerar árvores diferentes, mas o custo é sempre 59). Exemplo de profundidades: A=3, B=3, C=2, D=2, E=2 → 6+9+10+14+20 = 59. (c) 5 símbolos → 3 bits → 27 × 3 = **81** bits (Huffman economiza 22/81 ≈ 27%).

**E5.** 100|101|0|111 = **cbad**. 1100|0|1101|0 = **faea**.

**E6.** **Não**: "0" (a) é prefixo de "01" (b). "011" pode ser lido como a·c (0·11) ou b·? (01·1 → "1" não é código) — a ambiguidade/prefixo impede decodificar lendo da esquerda para a direita sem olhar adiante. Huffman nunca gera isso.

**E7.** Razões valor/peso: 4 = 16,7; 2 = 10; 3 = 5; 1 = 2. (a) Fracionária: item 4 (3 kg, 50) + item 2 (4 kg, 40) + 3/6 do item 3 (15) = **105**. (b) 0-1: melhor combinação que cabe em 10 kg: itens 2 + 4 (7 kg) = **90** (2+3 = 70; 3+4 = 80; 1+4 = 60).

**E8.** Escolha gulosa: dá para chegar ao ótimo global fazendo a melhor escolha local, sem resolver subproblemas antes. Subestrutura ótima: a solução ótima contém soluções ótimas dos subproblemas. A **PD também exige subestrutura ótima** (mas não a escolha gulosa).

**E9.** (a) Kruskal: AC(1) ✓, BC(2) ✓, DE(3) ✓, AB(4) ✗ ciclo, BD(5) ✓ → **total 1+2+3+5 = 11**, 4 arestas = |V| − 1. (b) Prim a partir de A: AC(1) → de {A,C}: BC(2) → de {A,B,C}: BD(5) (CD=8, CE=9) → de {A,B,C,D}: DE(3) → ordem **AC, CB, BD, DE**, total 11.

**E10.** **AB (4)**: A e B já estão na mesma componente {A, B, C} (ligados por AC e BC) → incluir formaria ciclo.

**E11.** Minimização: C ≤ 1,5 × 40 = **60**. Maximização: C ≥ C*/2 → C* ≤ 2 × 35 = **70**.

**E12.** Escolhe bc → C = {b, c}; remove ab, bc, cd. Sobra de → C = {b, c, d, e} (4). Ótima: {b, d} (2) cobre ab, bc, cd, de. Razão **4/2 = 2** (pior caso atingido).

**E13.** Porque as arestas de A não têm vértices em comum, e toda cobertura precisa de pelo menos uma ponta de cada aresta → precisa de pelo menos |A| vértices distintos. Elas não compartilham vértices porque, ao escolher (u, v), o algoritmo remove todas as arestas que tocam u ou v.

**E14.** c(H) ≤ c(W) = 2c(T) ≤ 2c(H*). A desigualdade triangular entra em **c(H) ≤ c(W)** (os atalhos que pulam vértices repetidos não aumentam o custo). c(T) ≤ c(H*) vem de tirar uma aresta do ciclo ótimo.

**E15.** O(n^(1/ε)): **PTAS sim** (polinomial para ε fixo), **FPTAS não** (exponencial em 1/ε). O(n²/ε³): **FPTAS** (polinomial em n e 1/ε), logo também PTAS.

**E16.** S3 cobre 4 novos ({3,4,5,6}) → sobra {1,2} → S1 cobre 2 → **{S3, S1}**.

**E17.** 5→5; 28→1; 19→1; 15→6; 20→2; 33→6; 12→3; 17→8; 10→1.
Posição 1: 10 → 19 → 28 · 2: 20 · 3: 12 · 5: 5 · 6: 33 → 15 · 8: 17 · 0, 4, 7: vazias.

**E18.** (a) Linear: 10→10; 22→0; 31→9; 4→4; 15→4 ocupada→**5**; 28→6; 17→6 ocupada→**7**; 88→0 ocupada→**1**; 59→4,5,6,7 ocupadas→**8**.
Tabela: [0]=22, [1]=88, [2]=–, [3]=–, [4]=4, [5]=15, [6]=28, [7]=17, [8]=59, [9]=31, [10]=10.
(b) Hash duplo: 15: h1=4 ocup., h2=6 → 10 ocup. → 16 mod 11 = **5**. 28: **6**. 17: h1=6 ocup., h2=8 → 14 mod 11 = **3**. 88: h1=0 ocup., h2=9 → 9 ocup. → 18 mod 11 = **7**. 59: h1=4 ocup., h2=10 → 14 mod 11 = 3 ocup. → 24 mod 11 = **2**.
Tabela: [0]=22, [1]=–, [2]=59, [3]=17, [4]=4, [5]=15, [6]=28, [7]=88, [8]=–, [9]=31, [10]=10.

**E19.** 15: 4 ocup. → i=1: 4+1+3 = **8**. 28: **6**. 17: 6 ocup. → i=1: 10 ocup. → i=2: 6+2+12 = 20 mod 11 = 9 ocup. → i=3: 6+3+27 = 36 mod 11 = **3**. 88: 0 → 4 → 3 → 8 → 8 → 3 → 4 → 0 todos ocupados (i=0..7) → i=8: 0+8+192 = 200 mod 11 = **2**. 59: 4 ocup. → i=1: 8 ocup. → i=2: 4+2+12 = 18 mod 11 = **7**.
Tabela: [0]=22, [2]=88, [3]=17, [4]=4, [6]=28, [7]=59, [8]=15, [9]=31, [10]=10.

**E20.** 123456 × 0,6180339887 = 76300,0041151... → parte fracionária 0,0041151 → × 10000 = 41,15 → **41**.

**E21.** Sem sucesso: ≤ 1/(1 − 0,75) = **4**. Com sucesso: ≤ (1/0,75) · ln 4 ≈ 1,333 × 1,386 ≈ **1,85**.

**E22.** Uma busca para quando encontra posição vazia; se uma posição no meio da sequência de sondagem for esvaziada, chaves inseridas depois dela "somem" para a busca. Solução: marcar com **DELETED** (a busca continua passando; a inserção pode reutilizar). Por isso, quando há muitas remoções, prefere-se encadeamento.

**E23.** h1(27) = 27 mod 13 = 1; h2(27) = 1 + (27 mod 11) = 1 + 5 = 6. Sequência: 1, 7, 13 mod 13 = **0**, 19 mod 13 = **6** → **1, 7, 0, 6**.

**E24.** (a)
```
              15
           /      \
          6        18
        /   \     /  \
       3     7   17   20
      / \     \
     2   4     13
              /
             9
```
(b) 2, 3, 4, 6, 7, 9, 13, 15, 17, 18, 20. (c) **4** (caminho 15→6→7→13→9). (d) Sucessor de 15 = **17** (mínimo da subárvore direita); de 13 = **15** (sem filho direito; sobe: 13 é filho direito de 7, 7 é filho direito de 6, 6 é filho **esquerdo** de 15 → para em 15); de 20 = **NIL** (é o máximo). (e) Predecessor de 6 = **4** (máximo da subárvore esquerda); de 17 = **15** (sem filho esquerdo; sobe: 17 é filho esquerdo de 18, 18 é filho **direito** de 15 → 15).

**E25.** 6 tem dois filhos → sucessor y = mínimo da subárvore direita = **7**, que é **filho direito** de 6 → **caso (c)**: 7 sobe para o lugar de 6 e herda o filho esquerdo 3; mantém seu filho direito 13. Resultado: 15 → esquerda 7 (esquerda 3 [2, 4], direita 13 [esquerda 9]).

**E26.** 15 tem dois filhos → sucessor = mínimo da subárvore direita = **17**, que **não** é filho direto de 15 (é filho de 18) → **caso (d)**: TRANSPLANT(17, 17.direita = NIL) (18 fica sem filho esquerdo); 17.direita = 18; depois 17 assume o lugar de 15 com esquerda = 6. Nova raiz **17**.

**E27.** 50 (teto 50), 30 (piso 30), 45 (teto 45), 35 (piso 35), 40 (teto 40), 38 → todos dentro de (35, 40) → **possível**. Segunda: 50, 30, 45 (teto 45), **47** > 45 → **impossível**.

**E28.** Vira uma "lista" para a direita: altura **n − 1**; busca **Θ(n)** no pior caso.

**E29.** (a) **V** (preto pode ter filhos de qualquer cor). (b) **F** (a raiz é sempre preta; o fixup pinta). (c) **F** (o que é igual é o nº de nós **pretos**). (d) **V** (h ≤ 2 lg(n+1)). (e) **F** (rotação preserva a ordem em ordem). (f) **F** (é pintado de **vermelho**).

**E30.**
- 10: raiz → **preta**.
- 20: filho direito de 10, vermelho; pai preto → nada a fazer.
- 30: filho direito de 20, vermelho; pai 20 vermelho, tio (esquerdo de 10) NIL preto, z "de fora" → **caso 3**: 20 preto, 10 vermelho, LEFT-ROTATE(10) → **20(P)**, 10(V), 30(V).
- 15: filho direito de 10, vermelho; pai 10 vermelho, tio 30 vermelho → **caso 1**: 10 e 30 pretos, 20 vermelho → z = 20 é a raiz → pinta de preto → **20(P)**; 10(P) com filho direito 15(V); 30(P).

**E31.** h ≤ 2 lg(1001) ≈ 2 × 9,97 ≈ 19,93 → **h ≤ 19**.

**E32.** Rubro-negra: menos rotações em inserção/remoção (≤ 2 e ≤ 3), melhor quando há muitas atualizações. AVL: mais rigidamente balanceada (altura menor), buscas um pouco mais rápidas.

**E33.** 1-c, 2-d, 3-e, 4-a, 5-b.

**E34.** Porque a prova precisa de c(T) ≤ c(H*): a MST é a árvore geradora **mais barata**, então seu custo é limite inferior do ciclo ótimo (tirando uma aresta do ciclo ótimo sobra uma árvore geradora, que custa pelo menos c(T)). Com uma árvore qualquer, esse limite não valeria.

---

## Checklist para a noite
- [ ] Refazer à mão a seleção de atividades (E1) e uma árvore de Huffman (E4).
- [ ] Rodar Kruskal e Prim no mesmo grafo (E9) e conferir que dá o mesmo peso.
- [ ] Saber escrever as duas provas de 2-aproximação (vertex cover e TSP).
- [ ] Fazer as tabelas de sondagem linear e dupla (E18) sem olhar.
- [ ] Inserir/remover numa ABB (E24–E26) e achar sucessor/predecessor.
- [ ] Inserir numa rubro-negra (E30) dizendo o caso do fixup.
- [ ] Revisar as resoluções das Ativ. 07, 08 e 09 (`atividades-moodle/`).
- [ ] Montar a folha A4 com os itens [FOLHA] deste arquivo + os da `recapitulacao-geral.md`.
