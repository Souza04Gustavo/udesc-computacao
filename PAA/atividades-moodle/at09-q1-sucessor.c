#include <stdio.h>
#include <stdlib.h>

typedef struct node_s {
    struct node_s *left, *right, *p;
    int key;
} node_t;

typedef struct binary_tree_s {
    node_t *root;
} binary_tree_t;

binary_tree_t *binary_tree_create(void) {
    binary_tree_t *tree = malloc(sizeof(binary_tree_t));
    if (tree == NULL) {
        return NULL;
    }
    tree->root = NULL;
    return tree;
}

node_t* binary_tree_insert(binary_tree_t *tree, int key) {
    if (tree == NULL) {
        return NULL;
    }

    node_t *new_node = malloc(sizeof(node_t));
    if (new_node == NULL) {
        return NULL;
    }
    new_node->key = key;
    new_node->left = NULL;
    new_node->right = NULL;
    new_node->p = NULL;

    if (tree->root == NULL) {
        tree->root = new_node;
        return new_node;
    }

    node_t *current = tree->root;
    node_t *parent = NULL;
    while (current != NULL) {            /* desce até achar a posição vazia */
        parent = current;
        if (key < current->key)
            current = current->left;
        else                             /* maior ou igual vai para a direita */
            current = current->right;
    }

    new_node->p = parent;                /* importante para o sucessor subir */
    if (key < parent->key)
        parent->left = new_node;
    else
        parent->right = new_node;

    return new_node;
}

/* TREE-MINIMUM(x): desce sempre para a esquerda */
node_t *binary_tree_minimum(node_t *x) {
    if (x == NULL) {
        return NULL;
    }
    while (x->left != NULL) {
        x = x->left;
    }
    return x;
}

/* TREE-SUCCESSOR(x) */
node_t *binary_tree_successor(node_t *x) {
    if (x == NULL) {
        return NULL;
    }
    /* Caso 1: tem subárvore direita -> mínimo da subárvore direita */
    if (x->right != NULL) {
        return binary_tree_minimum(x->right);
    }
    /* Caso 2: sobe até chegar por um filho esquerdo */
    node_t *y = x->p;
    while (y != NULL && x == y->right) {
        x = y;
        y = y->p;
    }
    return y;
}
