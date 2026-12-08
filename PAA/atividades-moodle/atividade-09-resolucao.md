# Atividade 09 — Resolução comentada

Base: slide **S9** (Árvores binárias de busca e árvores rubro-negras) + Cormen caps. 12 e 13.

## Gabarito rápido
| Q | Resp. | Q | Resp. |
|---|---|---|---|
| 1 | código (arquivo `at09-q1-sucessor.c`) | 12 | d |
| 2 | d | 13 | d |
| 3 | **a, b e c são todas impossíveis** (ver nota) | 14 | c |
| 4 | b | 15 | c |
| 5 | c | 16 | d |
| 6 | b | 17 | c |
| 7 | b | 18 | **só e** |
| 8 | d | 19 | b |
| 9 | d | 20 | a |
| 10 | c | 21 | **só b** |
| 11 | d | | |

---

## Conceitos-base (S9)
- **Propriedade de ABB**: para todo nó x, chaves da subárvore esquerda ≤ x.key ≤ chaves da subárvore direita (no slide: esquerda menor, direita maior ou igual).
- Operações (busca, mínimo, máximo, sucessor, predecessor, inserção, remoção) custam **O(h)**, h = altura.
  - Árvore balanceada/completa: h = Θ(lg n). Degenerada (inserção em ordem): h = Θ(n).
- **Percurso em ordem** (esq, raiz, dir) imprime as chaves em **ordem crescente**.
- **Mínimo**: desce sempre à esquerda. **Máximo**: desce sempre à direita.
- **Sucessor de x**: se x tem filho direito → mínimo da subárvore direita; senão → sobe até o primeiro ancestral do qual x está na subárvore **esquerda**.
- **Predecessor**: simétrico (máximo da subárvore esquerda; ou sobe até vir por um filho direito).
- **Remoção** (via TRANSPLANT): (a) sem filho esquerdo → sobe o direito; (b) sem filho direito → sobe o esquerdo; (c/d) dois filhos → substitui pelo **sucessor** y (menor da subárvore direita, que não tem filho esquerdo).
- **Rubro-negra**, 5 propriedades:
  1. Todo nó é vermelho ou preto.
  2. A raiz é preta.
  3. Toda folha (NIL) é preta.
  4. Nó vermelho tem os dois filhos pretos (não há dois vermelhos seguidos).
  5. Todo caminho de um nó até as folhas NIL descendentes tem o mesmo nº de nós pretos (altura negra).
  - Consequência: **h ≤ 2 lg(n + 1) = O(lg n)**; caminho mais longo ≤ 2× o mais curto.
  - Inserção: nó novo **vermelho**; pode quebrar a 2 (se for a raiz) ou a 4; conserta com **recoloração e rotações**.
  - AVL: diferença de alturas das subárvores ≤ 1 em todo nó (mais rígida). Rubro-negra: mais flexível, mas ainda O(lg n).

---

## Questão 1 — Sucessor em C
Implementa TREE-MINIMUM e TREE-SUCCESSOR exatamente como o pseudocódigo. Ponto-chave: o `insert` precisa preencher `new_node->p` (pai), porque o caso 2 do sucessor **sobe** pela árvore.

Teste com 5 3 2 7 10 2 1 6:
```
            5
          /   \
         3     7
        /     / \
       2     6   10
      / \
     1   2
```
- Mínimo: 5 → 3 → 2 → 1 → **1** ✓
- Sucessor de 6: não tem filho direito → sobe: pai 7, e 6 é filho **esquerdo** de 7 → para → **7** ✓
- (Extras testados: sucessor de 10 = NULL; de 7 = 10; de 5 = 6 (mínimo da direita); do 2 repetido = 3.)

## Questão 2 — d
Definição de ABB: esquerda menor, direita maior que a chave do nó. (a) é propriedade de heap/árvore completa; (b) árvore cheia; (c) ABB não precisa ser balanceada.

## Questão 3 — sequências impossíveis na busca por 363
Método: cada nó visitado define um **intervalo** onde os próximos precisam estar. Se 363 < nó, vai à esquerda → o nó vira **limite superior**; se 363 > nó, vai à direita → vira **limite inferior**. Um valor fora do intervalo é impossível.

- **a)** 925 (sup 925) → 202 (inf 202) → 911 (sup 911) → 240 (inf 240) → **912**: precisa estar em (240, 911), mas 912 > 911 → **impossível**.
- **b)** 935 (sup 935) → 278 (inf 278) → 347 (inf 347) → 621 (sup 621) → **299**: precisa estar em (347, 621), mas 299 < 347 → **impossível**.
- **c)** mesma sequência até 299 → **impossível** pelo mesmo motivo.
- **d)** 2, 252, 401, 398, 330, 344, 397, 363 → todos dentro dos intervalos → possível.
- **e)** 2, 399, 387, 219, 266, 382, 381, 278, 363 → possível (último intervalo (278, 381) contém 363).
- **f)** 924, 220, 911, 244, 898, 258, 362, 363 → possível.

**Nota:** a questão é de escolha única, mas a, b e c são todas impossíveis. No livro (Ex. 12.2-1) as inválidas são a de 912 (aqui a) e a de 299 (aqui c); a b parece ser uma variação que também ficou inválida. Se precisar marcar uma, as do livro são a e c.

## Questão 4 — b
Chave menor que a do nó → só pode estar na subárvore **esquerda**.

## Questão 5 — c
Árvore 8 (raiz), 3 à esquerda, 10 à direita. Inserir 6: 6 < 8 → esquerda (3); 6 > 3 → **filho direito do 3**.

## Questão 6 — b
Percurso em ordem em ABB = chaves em **ordem crescente**.

## Questão 7 — b
Mínimo: seguir ponteiros à **esquerda** até um nó sem filho esquerdo (TREE-MINIMUM).

## Questão 8 — d
Máximo: o nó **mais à direita** (seguir à direita até não ter filho direito).

## Questão 9 — d
Busca custa **O(h)**. Só vira O(lg n) se a árvore for balanceada; degenerada é O(n).

## Questão 10 — c
Inserir 1, 2, 3, 4, 5 em ordem: cada um vira filho direito do anterior → árvore **degenerada** (uma "lista"), altura n − 1. A propriedade de busca continua válida.

## Questão 11 — d
Com subárvore direita não vazia, o sucessor é o **menor nó da subárvore direita** (linha 2 do TREE-SUCCESSOR).

## Questão 12 — d
Nó com dois filhos: substituir pela chave do **sucessor** (ou predecessor) e remover o sucessor da posição original. O sucessor não tem filho esquerdo, então sua remoção é um caso simples.

## Questão 13 — d
Altura de ABB: O(lg n) se balanceada, **O(n) no pior caso** (degenerada). Não é "sempre lg n".

## Questão 14 — c
Simétrico da Q11: predecessor = **maior nó da subárvore esquerda**.

## Questão 15 — c
Objetivo das regras rubro-negras: **limitar o desbalanceamento** e garantir altura **O(lg n)**.

## Questão 16 — d
Cores: **vermelho e preto**.

## Questão 17 — c
Raiz **preta** (propriedade 2).

## Questão 18 — só e
Proibido: **nó vermelho com filho vermelho** (propriedade 4). Todas as outras combinações são permitidas: vermelho com filhos pretos (a, d), preto com filho vermelho (b) ou preto (c, f). (Questão de múltipla marcação: marque só a e.)

## Questão 19 — b
Propriedade 5 (altura negra): todo caminho de um nó até as folhas NIL descendentes tem a **mesma quantidade de nós pretos**.

## Questão 20 — a
h ≤ 2 lg(n + 1) → **O(lg n)**.

## Questão 21 — só b
(a) é a regra da **AVL**, não da rubro-negra; (b) correta: balanceamento menos rígido, mas O(lg n); (c) falso (folhas podem estar em níveis diferentes); (d) falso (há garantia de O(lg n)). Marque só b.
