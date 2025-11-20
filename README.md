# Sistema de Certificados com QR Code

Documentação do projeto `certificadosonline` — sistema simples em PHP + MySQL que gera certificados em PDF com QR code para verificação.

## Visão geral

Este projeto permite:
- Registrar participantes (via `index.php`).
- Gerar certificados em PDF para um participante, incluindo QR code (SVG) que aponta para uma página de verificação (`verificar.php`).
- Salvar o PDF gerado em `certificados/` e registrar o código de verificação no banco de dados.
- Verificar a autenticidade de um certificado via código ou leitura do QR.

Tecnologias principais:
- PHP 7.4+/8+
- MySQL
- DOMPDF (para gerar PDFs)
- chillerlan/php-qrcode (gera QR em SVG)
- Bootstrap (UI)

## Estrutura de arquivos (principais)

- `index.php` — lista e formulário de cadastro de participantes.
- `gerar_certificado.php` — script que gera o certificado (HTML -> PDF). Salva cópia em `certificados/` e força download.
- `modelo_certificado.php` — template HTML do certificado (usado pelo DOMPDF).
- `verificar.php` — formulário de busca por código de verificação.
- `verificar_certificado.php` — página que mostra os dados do certificado encontrado.
- `includes/conexao.php` — conexão com o banco de dados (ajuste suas credenciais aqui).
- `assets/` — CSS, JS e imagens (logo em `assets/img/logo.png`).
- `certificados/` — diretório onde os PDFs são salvos (é criado automaticamente).
- `database/certificados_db.sql` — esquema SQL para criar as tabelas necessárias.

## Requisitos do ambiente

- PHP 7.4 ou superior.
- Extensões PHP recomendadas: `mbstring`, `dom`, `xml`, `fileinfo`, `openssl`.
- `composer` para instalar dependências.
- Servidor web (Apache/Nginx) com PHP ou uso do servidor embutido do PHP para testes.
- MySQL / MariaDB.

Observação: o QR é gerado em SVG (sem depender de GD), então a extensão `gd` não é necessária para o funcionamento do QR. O DOMPDF consegue renderizar SVG incorporado no HTML.

## Instalação rápida (desenvolvimento local)

1. Clone / copie o projeto para seu servidor (ou abra a pasta no Windows):

```powershell
# a partir da raiz do projeto
cd d:\PROJECTOS\PHP\certificadosonline
```

2. Instale dependências via Composer (se ainda não estiverem presentes):

```powershell
composer install
```

3. Importe o banco de dados:

```powershell
# ajuste usuário e senha conforme seu ambiente
mysql -u SEU_USUARIO -p < database\certificados_db.sql
```

4. Configure a conexão com o banco em `includes/conexao.php` (host, usuário, senha, database).

5. Inicie um servidor de desenvolvimento (opcional):

```powershell
php -S localhost:8000 -t .
```

6. Acesse `http://localhost:8000/index.php` (ou pelo virtual host configurado).

## Como gerar um certificado

1. Na página `index.php` registre um participante (nome, email, curso).
2. Clique em "Gerar" na linha do participante; o script `gerar_certificado.php` recebe `participante_id` e:
   - Gera um código de verificação único (ex.: A0123).
   - Gera o QR code como SVG apontando para `verificar.php?codigo=A0123`.
   - Renderiza `modelo_certificado.php` em HTML (com logo embutida em base64) e converte para PDF com DOMPDF.
   - Salva o PDF em `certificados/cert_A0123.pdf` e atualiza a coluna `arquivo_pdf` na tabela `certificados`.
   - Força o download do PDF no navegador.

## Como verificar um certificado

1. Acesse `verificar.php` e insira o código de verificação (ou use o QR code). O QR redireciona para a mesma página com `?codigo=...`.
2. Se o código existir no banco, a página mostrará os dados do certificado e um link para baixar o PDF salvo.

## Personalização do visual do certificado

- O layout está em `modelo_certificado.php`. Edite HTML/CSS neste arquivo para alterar tipografia, cores, posições.
- Para trocar o logotipo, substitua `assets/img/logo.png` por sua imagem (recomendo PNG com fundo transparente). O script irá embuti-lo automaticamente em base64.

Boas práticas:
- Teste o template abrindo o HTML no navegador antes de gerar o PDF.
- Mantenha o arquivo de imagem com dimensões adequadas (por exemplo, 600×200) para melhor renderização.

## Problemas comuns e soluções

- QR aparece como texto codificado ou não aparece:
  - O projeto já gera QR em SVG (sem GD). Se você ainda vê texto estranho, verifique se `modelo_certificado.php` imprime `$qr_svg` (procure `<?php echo $qr_svg; ?>`).
  - Abra o PDF em outro visualizador para confirmar (alguns leitores agridem SVGs complexos).

- Mensagens de erro relacionadas ao GD (PNG) ocorrendo:
  - Isso acontece se a geração do QR estiver configurada para PNG; a versão deste projeto usa SVG para evitar a dependência do GD.

- Permissão ao salvar em `certificados/`:
  - No Windows, verifique se o usuário do servidor tem permissão de escrita na pasta. No Linux, `chown`/`chmod` adequados.

- PDF em branco ou com layout quebrado:
  - Verifique se o HTML gerado é válido. DOMPDF tem limitações CSS (flexbox e propriedades modernas podem não ser totalmente suportadas).
  - Simplifique estilos e prefira layouts baseados em blocos (divs) e posicionamentos simples.

## Banco de dados

- O arquivo `database/certificados_db.sql` contém a estrutura das tabelas `participantes` e `certificados`.

Exemplo mínimo de tabelas:

```sql
-- participantes
CREATE TABLE participantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  curso VARCHAR(255) NOT NULL
);

-- certificados
CREATE TABLE certificados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participante_id INT NOT NULL,
  codigo_verificacao VARCHAR(16) NOT NULL UNIQUE,
  data_emissao DATETIME NOT NULL,
  arquivo_pdf VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (participante_id) REFERENCES participantes(id)
);
```

## Extensões e dependências

- `dompdf/dompdf` — já incluído via Composer.
- `chillerlan/php-qrcode` — para gerar QR (usado como SVG).

## Testes e validação

- Geração manual: use `index.php` para criar um participante e gerar um certificado.
- Valide o QR com um leitor no celular; ele deve abrir `verificar.php?codigo=...` e mostrar os detalhes.

## Próximos passos sugeridos

- Adicionar logs de geração para auditoria.
- Implementar paginação e filtros na listagem de participantes.
- Adicionar autenticação para páginas administrativas.
- Criar testes automatizados (PHPUnit) para validar geração e verificação.

## Contato / Suporte

Se precisar que eu ajuste o template, remova o texto codificado no rodapé ou gere exemplos de certificados, diga qual mudança deseja e eu posso editar os arquivos diretamente.

---
Documentação gerada automaticamente pelo assistente em novembro de 2025.
