#include <stdio.h>

/* Heap de máximo em vetor com índice base 0 (igual ao slide S04).
   Base 0: pai = (i-1)/2, esquerdo = 2i+1, direito = 2i+2
   Base 1 (livro): pai = i/2, esquerdo = 2i, direito = 2i+1 */

int esquerdo(int i) { return 2 * i + 1; }
int direito(int i)  { return 2 * i + 2; }
int pai(int i)      { return (i - 1) / 2; }

void troca(int *a, int *b) {
    int aux = *a;
    *a = *b;
    *b = aux;
}

/* Pré-condição: as subárvores de esquerdo(i) e direito(i) já são heaps.
   Faz A[i] "descer" até o lugar certo. Custo O(lg n). */
void max_heapify(int A[], int i, int tam_heap) {
    int l = esquerdo(i);
    int r = direito(i);
    int maior = i;

    if (l < tam_heap && A[l] > A[maior])   /* filho esquerdo existe e é maior? */
        maior = l;
    if (r < tam_heap && A[r] > A[maior])   /* filho direito existe e é maior? */
        maior = r;

    if (maior != i) {                      /* algum filho é maior que A[i] */
        troca(&A[i], &A[maior]);
        max_heapify(A, maior, tam_heap);   /* continua descendo */
    }
}

/* Transforma um vetor qualquer em heap de máximo. Custo O(n).
   Começa no último nó que não é folha (n/2 - 1) e vai até a raiz. */
void build_max_heap(int A[], int n) {
    for (int i = n / 2 - 1; i >= 0; i--)
        max_heapify(A, i, n);
}

/* Heapsort: O(n lg n), in place. */
void heapsort(int A[], int n) {
    build_max_heap(A, n);
    for (int i = n - 1; i > 0; i--) {
        troca(&A[0], &A[i]);       /* o maior vai para o fim */
        max_heapify(A, 0, i);      /* heap diminui 1 e conserta a raiz */
    }
}

void imprime(int A[], int n) {
    for (int i = 0; i < n; i++) printf("%d ", A[i]);
    printf("\n");
}

int main(void) {
    int A[] = {2, 7, 4, 1, 9, 3};
    int n = sizeof(A) / sizeof(A[0]);

    build_max_heap(A, n);
    printf("Heap: ");
    imprime(A, n);

    heapsort(A, n);
    printf("Ordenado: ");
    imprime(A, n);
    return 0;
}
