# 📘 README - Exercícios de PHP (Formulários, Lógica e Funções)

## 📌 Sobre o Projeto

Este projeto reúne diversos exemplos e exercícios práticos utilizando **PHP com formulários HTML**, com foco no aprendizado de:

* Lógica de programação
* Validação de dados
* Estruturas condicionais e de repetição
* Manipulação de strings, arrays e números
* Trabalhar com datas usando `DateTime`

---

## 🧠 Conceitos Trabalhados

### 🔹 1. Processamento de Formulários

Todos os exemplos utilizam o padrão:

```php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Processa os dados
}
```

### 🔹 2. Validação de Dados

* `isset()` → verifica se existe
* `!empty()` → verifica se não está vazio
* `filter_var()` → valida números

---

## 📂 Exemplos Implementados

### 🟢 1. Média Aritmética

* Lê 3 notas
* Valida valores entre 0 e 10
* Calcula média

📌 Conceitos:

* `FILTER_VALIDATE_FLOAT`
* `number_format()`

---

### 🔵 2. Tabuada

* Lê um número inteiro
* Gera tabuada de 1 a 10

📌 Conceitos:

* `FILTER_VALIDATE_INT`
* `for`

---

### 🟣 3. Cálculo de IMC

* Lê peso e altura
* Calcula IMC
* Classifica resultado

📌 Conceitos:

* Operações matemáticas
* `if / elseif / else`

---

## 🧪 Exercícios Propostos

### 📗 Bloco 1: Sequenciais

* Conversor de moedas
* Área e perímetro
* Consumo de combustível

---

### 📘 Bloco 2: Condicionais (if/else)

* Situação do aluno
* Verificador de idade
* Par ou ímpar

---

### 📙 Bloco 3: Switch/Case

* Dia da semana
* Calculadora simples
* Mês por extenso

---

### 📕 Bloco 4: Laços de Repetição

* Fatorial
* Somatório
* Números pares no intervalo

---

### 📓 Bloco 5: Arrays

* Média de várias notas
* Lista de compras
* Maior valor

---

## 🔤 Funções de String

| Função          | Descrição                |
| --------------- | ------------------------ |
| `strlen()`      | Conta caracteres         |
| `str_replace()` | Substitui texto          |
| `substr()`      | Extrai parte da string   |
| `strtolower()`  | Minúsculas               |
| `strtoupper()`  | Maiúsculas               |
| `ucfirst()`     | Primeira letra maiúscula |
| `trim()`        | Remove espaços           |
| `explode()`     | String → array           |
| `implode()`     | Array → string           |
| `strpos()`      | Busca posição            |
| `sprintf()`     | Formata texto            |

---

## 🔢 Funções Numéricas

| Função            | Descrição            |
| ----------------- | -------------------- |
| `number_format()` | Formata números      |
| `round()`         | Arredonda            |
| `ceil()`          | Arredonda para cima  |
| `floor()`         | Arredonda para baixo |
| `abs()`           | Valor absoluto       |
| `mt_rand()`       | Número aleatório     |
| `max()`           | Maior valor          |
| `min()`           | Menor valor          |
| `pow()`           | Potência             |
| `sqrt()`          | Raiz quadrada        |

---

## 🔍 Verificação de Tipos

| Função         | Descrição |
| -------------- | --------- |
| `is_numeric()` | É número  |
| `is_int()`     | É inteiro |
| `is_float()`   | É decimal |

---

## 📦 Funções de Array

| Função |
