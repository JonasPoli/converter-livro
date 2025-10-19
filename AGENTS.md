# Repository Guidelines

## Project Structure & Module Organization
Conversion scripts sit at the repository root. Raw lecture transcripts sourced from the Miudinho Uberaba YouTube channel (`https://www.youtube.com/c/MiudinhoUberaba`) live in `miudinho/` (or `txt/` for staging) before being copied into `fase00/`. `prepare_biblie.php` and the `p0.php` → `p2.php` scripts transform content through successive passes, emitting outputs into `fase01/`, `fase02/`, and `fase03/`. Shared regex and string utilities are centralized in `reforma.php`. Keep auxiliary HTML/PHP utilities (`imagem.php`, `search1.php`, etc.) grouped at the root; create topic-specific folders only when the files exceed a handful.

## Build, Test, and Development Commands
Run the full pipeline with `bash run.sh`; it executes each stage using PHP 7.4. You can also run stages individually (`/usr/local/opt/php@7.4/bin/php p1.php`) when debugging. Ensure destination folders (`fase01`–`fase03`) exist before running, because stages overwrite files in place. For ad-hoc experiments, duplicate a transcript into `fase00/` and run `php p0.php` to regenerate its downstream artifacts.

## Coding Style & Naming Conventions
Stick to PHP 7.4-compatible syntax, four-space indentation, and function braces on the next line as seen in `reforma.php`. Prefer descriptive camelCase names for helpers (`aplicarReforma`, `secoundAction`) and snake_case for temporary variables that mirror file names. Use `mb_*` functions or Unicode-aware regex flags when touching accented content, and keep literal replacements in uppercase/lowercase trios aligned across arrays.

## Testing Guidelines
There is no automated suite; regression checks rely on deterministic outputs. After modifying a stage, rerun it on a small sample (for example `php p2.php && diff fase03/sample_3.txt expected/`) and capture differences. Use `rg` to validate that expected markers (e.g., `# Capítulo`) still appear, and spot-check HTML assets in a browser when a script changes markup.

## Commit & Pull Request Guidelines
With no existing history, adopt Conventional Commit messages (`feat: add verse normalizer`, `fix: trim stray nbsp`). Limit each commit to one logical change and describe affected stages in the body. Pull requests should summarize input/output impacts, list sample files exercised, and attach diffs or screenshots for any HTML renderings. Link to tracking issues when available and call out manual steps reviewers must run.

## Data Handling Notes
Assume UTF-8 throughout; normalize files before committing. Avoid checking in generated `fase01`–`fase03` outputs unless they serve as fixtures. Compress large source batches (e.g., additional `Actions.zip`) and document extraction paths inside the PR.
