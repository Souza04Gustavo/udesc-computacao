# Atividade 08 — Resolução comentada (partes 1 e 2)

Base: slides **S07** (Algoritmos de Aproximação) e **S08** (Tabelas de Espalhamento).

## Gabarito rápido
| Q | Resp. | Q | Resp. |
|---|---|---|---|
| 1 | b | 11 | d (2) |
| 2 | b | 12 | c |
| 3 | a (30) | 13 | c (3, 4, 5) |
| 4 | b | 14 | a (75%) |
| 5 | c | 15 | a (O(1)) |
| 6 | b | 16 | b (0, 1, 2) |
| 7 | d (2) | 17 | c (4) |
| 8 | a | 18 | b (4) |
| 9 | c | 19 | d (5, 6, 9) |
| 10 | b | 20 | d (3) |

---

## Parte 1 — Algoritmos de aproximação (S07)

### Conceitos-base
- Problemas NP-completos/NP-difíceis: sem algoritmo polinomial conhecido para a solução ótima.
- Algoritmo de aproximação: roda em **tempo polinomial** e devolve uma solução **viável** com **garantia** de quão longe fica do ótimo.
- **Razão de aproximação**: ρ(n) = max(C/C*, C*/C) ≥ 1 (C = custo aproximado, C* = ótimo).
  - Minimização: C ≤ ρ·C*.
  - Maximização: C ≥ C*/ρ.

**Q1 — b.** O objetivo é soluções viáveis com garantia conhecida de proximidade do ótimo. (a) ignora qualidade; (c) seria resolver P = NP; (d) não faz sentido.

**Q2 — b.** Fator 2 em minimização: C ≤ 2·C*. É limite superior ("no máximo"), não igualdade; pode até achar o ótimo.

**Q3 — a (30).** Maximização com fator 3: C ≥ C*/3 = 90/3 = **30**. (270 seria o caso de minimização: C ≤ 3·90.)

**Q4 — b.** APPROX-VERTEX-COVER: enquanto houver aresta não coberta, pega uma aresta (u, v), coloca **u e v** em C e remove todas as arestas cobertas por u ou v. Tempo O(|V| + |E|).

**Q5 — c.** Prova do fator 2: seja A o conjunto das arestas escolhidas. Elas **não compartilham vértices** (emparelhamento), então qualquer cobertura, inclusive a ótima, precisa de pelo menos 1 vértice de cada → |C*| ≥ |A|. O algoritmo pega 2 por aresta → |C| = 2|A| ≤ 2|C*|.

**Q6 — b.** Set Cover guloso: escolhe sempre o subconjunto que cobre **mais elementos ainda não cobertos**. Garantia (ln|X| + 1).

**Q7 — d (2).** APPROX-TSP-TOUR (TSP métrico, com desigualdade triangular): árvore geradora mínima T (Prim) → passeio completo W (percorre cada aresta de T duas vezes) → atalhos (pré-ordem) → ciclo H. c(H) ≤ c(W) = 2c(T) ≤ 2c(H*). Tempo O(|V|²).

**Q8 — a.** Tirando uma aresta de qualquer ciclo hamiltoniano (inclusive o ótimo H*), sobra uma árvore geradora; como a MST é a árvore geradora de menor custo, c(T) ≤ c(H*). Logo a MST é limite inferior.

**Q9 — c.** Fator é garantia de **pior caso**: fator 2 garante C ≤ 2C*, fator 3 garante C ≤ 3C*. Em uma instância específica o de fator 3 pode até acertar melhor; a garantia teórica do fator 2 é que é melhor.

**Q10 — b.** Característica: **tempo polinomial + garantia de qualidade** (e solução viável).

---

## Parte 2 — Tabelas de espalhamento (S08)

### Conceitos-base
- Dicionário: inserir, buscar, remover. Hash: guarda a chave k na posição **h(k)**. Pior caso Θ(n); médio **Θ(1)** sob hipóteses razoáveis.
- Método da divisão: **h(k) = k mod m**.
- **Colisão**: duas chaves com o mesmo h(k).
  - **Encadeamento**: cada posição tem uma lista; colisões vão para a mesma lista.
  - **Endereçamento aberto**: tudo dentro da tabela; em colisão, segue uma **sequência de sondagem** h(k, 0), h(k, 1), ...
    - Linear: (h'(k) + i) mod m
    - Quadrática: (h'(k) + c1·i + c2·i²) mod m (aqui c1 = 0, c2 = 1)
    - Hash duplo: (h1(k) + i·h2(k)) mod m
- **Fator de carga** α = n/m (elementos / posições).

**Q11 — d (2).** 123 mod 11: 11 × 11 = 121; 123 − 121 = **2**.

**Q12 — c.** No encadeamento separado, as duas chaves ficam na **mesma lista** da posição h(k). Nada é descartado nem substituído.

**Q13 — c (3, 4, 5).** h(k) = k mod 7, sondagem linear:
- 10 mod 7 = 3 → posição 3 livre → **3**
- 17 mod 7 = 3 → 3 ocupada → tenta 4 → **4**
- 24 mod 7 = 3 → 3 ocupada, 4 ocupada → tenta 5 → **5**

**Q14 — a (75%).** α = n/m = 75/100 = 0,75 = **75%**.

**Q15 — a (O(1) em média).** Com hash uniforme, cada lista tem em média α elementos → busca Θ(1 + α); se n = O(m), α é constante → **O(1)**. (Pior caso continua O(n): todas na mesma lista.)

**Q16 — b (0, 1, 2).** k mod 11, linear:
- 22 mod 11 = 0 → **0**
- 33 mod 11 = 0 → 0 ocupada → **1**
- 44 mod 11 = 0 → 0 e 1 ocupadas → **2**

**Q17 — c (4).** 10 mod 7 = 3. Posição 3 ocupada → i = 1: (3 + 1) mod 7 = **4** (livre). As posições 1 e 2 não importam, porque a sondagem começa em 3 e só anda para frente.

**Q18 — b (4).** 22 mod 11 = 0. Sequência (0 + i²) mod 11:
- i = 0 → 0 (ocupada)
- i = 1 → 0 + 1 = 1 (ocupada)
- i = 2 → 0 + 4 = **4** (livre)
Pegadinha: a quadrática pula a posição 2 e 3.

**Q19 — d (5, 6, 9).** (5 + i²) mod 11: i = 0 → 5; i = 1 → 6; i = 2 → 5 + 4 = **9**.

**Q20 — d (3).** h1(22) = 22 mod 11 = 0; h2(22) = 1 + (22 mod 10) = 1 + 2 = 3. Sequência (0 + i·3) mod 11:
- i = 0 → 0 (ocupada)
- i = 1 → 3 (livre) → **3**
A posição 1 ocupada é distração: o hash duplo pula de 3 em 3.
