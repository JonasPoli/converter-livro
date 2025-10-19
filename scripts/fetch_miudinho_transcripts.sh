#!/usr/bin/env bash

# Fetch Portuguese transcripts from Miudinho Uberaba videos or playlists.
# Requires: yt-dlp (https://github.com/yt-dlp/yt-dlp), perl, mktemp.

set -euo pipefail

script_name=$(basename "$0")
target_dir="miudinho"

usage() {
  cat <<EOF
Usage:
  $script_name --url <video_url> [--number 284] [--title "Mateus 15:10"] [--speaker "Aluizio Elias"]
  $script_name --url <playlist_url> --playlist --start-number 284 [--speaker "Aluizio Elias"]

Options:
  --url            YouTube video or playlist URL (Miudinho Uberaba channel recommended).
  --number         Episode number for single-video downloads (e.g. 284).
  --title          Lesson label appended after "Miudinho -" (e.g. "Mateus 15:10").
  --speaker        Speaker name wrapped in braces (e.g. "Aluizio Elias").
  --playlist       Treat URL as playlist and iterate through each video.
  --start-number   First episode number to assign when processing a playlist; ignored when --resume-from is supplied.
  --resume-from    Resume a playlist from the given video URL (sets the list to start at that video).
  --keep-srt       Keep intermediate .srt subtitle files beside the final .txt output.
  --lang           Comma-separated subtitle language codes to try (default: pt,pt-BR,pt-PT).
  -h, --help       Show this message.

Examples:
  $script_name --url "https://www.youtube.com/watch?v=XXXX" --number 284 \\
    --title "Mateus 15:10" --speaker "Aluizio Elias"

  $script_name --url "https://www.youtube.com/playlist?list=YYYY" --playlist \\
    --start-number 284 --speaker "Aluizio Elias"
EOF
}

log_step() {
  local idx="$1"
  local total="$2"
  local message="$3"
  if [[ -n "$idx" && -n "$total" ]]; then
    echo "[$idx/$total] $message"
  else
    echo "$message"
  fi
}

require_bin() {
  if ! command -v "$1" >/dev/null 2>&1; then
    echo "Error: missing dependency '$1'. Install it first." >&2
    exit 1
  fi
}

sanitize_filename() {
  # Replace slashes, colons, quotes, and collapse spaces.
  echo "$1" | sed -E 's/[\/:*?"<>|]/-/g; s/ +/ /g; s/ $//; s/^ //'
}

compose_basename() {
  local number="$1"
  local lesson="$2"
  local speaker="$3"
  local fallback="$4"
  local prefix=""
  local body=""

  if [[ -n "$number" ]]; then
    prefix=$(printf "#%03d" "$number")
  fi

  if [[ -n "$lesson" ]]; then
    body="$lesson"
  elif [[ -n "$fallback" ]]; then
    body="$fallback"
  else
    body="Miudinho"
  fi

  body=$(printf '%s' "$body" | sed -E 's/^[[:space:]]+//; s/[[:space:]]+$//; s/^#?[0-9]+[[:space:]]*-[[:space:]]*//; s/  +/ /g')

  if [[ -z "$body" ]]; then
    body="Miudinho"
  fi

  if [[ -n "$speaker" ]]; then
    local brace="{$speaker}"
    if [[ "$body" == *"$brace" ]]; then
      body="${body%"$brace"}"
      body=$(printf '%s' "$body" | sed -E 's/[[:space:]]+$//')
    fi
  fi

  local body_lower
  body_lower=$(printf '%s' "$body" | tr '[:upper:]' '[:lower:]')
  if [[ "$body_lower" != miudinho* ]]; then
    body="Miudinho - $body"
  fi

  if [[ -n "$speaker" ]]; then
    local speaker_lower
    speaker_lower=$(printf '%s' "$speaker" | tr '[:upper:]' '[:lower:]')
    local body_check
    body_check=$(printf '%s' "$body" | tr '[:upper:]' '[:lower:]')
    if [[ "$body_check" != *"$speaker_lower"* ]]; then
      body="$body {$speaker}"
    fi
  fi

  body=$(printf '%s' "$body" | sed -E 's/[[:space:]]+$//; s/^[[:space:]]+//; s/  +/ /g')

  if [[ -n "$prefix" ]]; then
    echo "$prefix - $body"
  else
    echo "$body"
  fi
}

ensure_target_dir() {
  mkdir -p "$target_dir"
}

subtitle_to_txt() {
  local input_path="$1"
  local output_path="$2"
  python3 - "$input_path" "$output_path" <<'PY'
import re
import sys
from pathlib import Path

inp = Path(sys.argv[1])
out = Path(sys.argv[2])

text = inp.read_text(encoding="utf-8", errors="ignore")
ext = inp.suffix.lower()

# Strip VTT header if present
if ext == ".vtt" and text.startswith("WEBVTT"):
    text = "\n".join(text.splitlines()[1:])

blocks = re.split(r"\r?\n\r?\n+", text.strip())
entries = []

for block in blocks:
    lines = [line.strip() for line in block.splitlines() if line.strip()]
    if not lines:
        continue

    if re.fullmatch(r"\d+", lines[0]):
        lines.pop(0)

    if not lines:
        continue

    timing_line = ""
    if "-->" in lines[0]:
        timing_line = lines.pop(0)

    if not lines:
        continue

    content = " ".join(lines)
    content = re.sub(r"\s+", " ", content).strip()
    content = re.sub(r"<[^>]+>", "", content)

    if not content:
        continue

    timestamp = ""
    if timing_line:
        match = re.match(r"(\d{1,2}):(\d{2}):(\d{2})", timing_line)
        if match:
            h, m, s = map(int, match.groups())
            timestamp = f"{h:02d}:{m:02d}:{s:02d}"

    entries.append((content, timestamp))

lines_out = []
for content, timestamp in entries:
    lines_out.append(content)
    if timestamp:
        lines_out.append(f" {timestamp}")
    lines_out.append("")

output = "\n".join(lines_out).strip() + "\n"
out.write_text(output, encoding="utf-8")
PY
}

attempt_download_subs() {
  local mode="$1"
  local lang="$2"
  local tmpdir="$3"
  local url="$4"

  if [[ "$mode" == "manual" ]]; then
    yt-dlp \
      --skip-download \
      --write-sub \
      --sub-langs "$lang" \
      --convert-subs "srt" \
      --sub-format "srt/srv3/vtt" \
      --output "$tmpdir/%(id)s.%(ext)s" \
      "$url" >/dev/null 2>&1
  else
    yt-dlp \
      --skip-download \
      --write-auto-sub \
      --write-auto-subs \
      --sub-langs "$lang" \
      --convert-subs "srt" \
      --sub-format "srt/srv3/vtt" \
      --output "$tmpdir/%(id)s.%(ext)s" \
      "$url" >/dev/null 2>&1
  fi
}

download_video_transcript() {
  local video_url="$1"
  local number="$2"
  local lesson="$3"
  local speaker="$4"
  local keep_srt="$5"
  local current_index="$6"
  local total_count="$7"
  shift 5
  shift 2
  local languages=("$@")

  log_step "$current_index" "$total_count" "Fetching video metadata..."
  local tmpdir
  tmpdir=$(mktemp -d)
  trap 'if [[ -n "${tmpdir:-}" && -d "$tmpdir" ]]; then rm -rf "$tmpdir"; fi' RETURN

  local metadata
  metadata=$(yt-dlp --skip-download --no-warnings --print "%(title)s" "$video_url")
  local title=${metadata:-Miudinho}
  log_step "$current_index" "$total_count" "Video title: $title"

  local subtitle_file=""
  local detected_lang=""
  local subtitle_mode=""
  for lang in "${languages[@]}"; do
    log_step "$current_index" "$total_count" "Trying manual subtitles ($lang)"
    attempt_download_subs "manual" "$lang" "$tmpdir" "$video_url"
    subtitle_file=$(find "$tmpdir" -maxdepth 1 \( -name "*.${lang}.srt" -o -name "*.${lang}.vtt" \) -print -quit)
    if [[ -n "$subtitle_file" ]]; then
      detected_lang="$lang"
      subtitle_mode="manual"
      break
    else
      log_step "$current_index" "$total_count" "Manual subtitles ($lang) not found"
    fi
  done

  if [[ -z "$subtitle_file" ]]; then
    for lang in "${languages[@]}"; do
      log_step "$current_index" "$total_count" "Trying auto subtitles ($lang)"
      attempt_download_subs "auto" "$lang" "$tmpdir" "$video_url"
      subtitle_file=$(find "$tmpdir" -maxdepth 1 \( -name "*.${lang}.srt" -o -name "*.${lang}.vtt" \) -print -quit)
      if [[ -n "$subtitle_file" ]]; then
        detected_lang="$lang"
        subtitle_mode="auto"
        break
      else
        log_step "$current_index" "$total_count" "Auto subtitles ($lang) not found"
      fi
    done
  fi

  if [[ -z "$subtitle_file" ]]; then
    log_step "$current_index" "$total_count" "Warning: no subtitles found for requested languages (${languages[*]})"
    echo "  URL: $video_url" >&2
    [[ -n "$current_index" && -n "$total_count" ]] && echo "Skipped item $current_index/$total_count"
    return 1
  fi

  local effective_number="$number"

  local basename
  basename=$(compose_basename "$effective_number" "$lesson" "$speaker" "$title")
  basename=$(sanitize_filename "$basename")
  local txt_path="$target_dir/$basename.txt"

  if [[ -n "$subtitle_mode" && -n "$detected_lang" ]]; then
    log_step "$current_index" "$total_count" "Using $subtitle_mode subtitles ($detected_lang)"
  fi

  subtitle_to_txt "$subtitle_file" "$txt_path"

  log_step "$current_index" "$total_count" "Saved transcript: $txt_path"

  if [[ "$keep_srt" == "true" ]]; then
    local srt_target="$target_dir/$basename.${detected_lang}.srt"
    if [[ "$subtitle_file" == *.vtt ]]; then
      mv "$subtitle_file" "${srt_target%.srt}.vtt"
      log_step "$current_index" "$total_count" "Saved VTT: ${srt_target%.srt}.vtt"
    else
      mv "$subtitle_file" "$srt_target"
      log_step "$current_index" "$total_count" "Saved SRT: $srt_target"
    fi
  else
    rm -f "$subtitle_file"
  fi
  rm -rf "$tmpdir"
  tmpdir=""
}

require_bin yt-dlp
require_bin perl
require_bin mktemp
require_bin python3

url=""
episode_number=""
lesson_title=""
speaker_name=""
is_playlist="false"
start_number=""
keep_srt="false"
language_codes="pt,pt-BR,pt-PT"
resume_from=""

while [[ $# -gt 0 ]]; do
  case "$1" in
    --url) url="$2"; shift 2 ;;
    --number) episode_number="$2"; shift 2 ;;
    --title) lesson_title="$2"; shift 2 ;;
    --speaker) speaker_name="$2"; shift 2 ;;
    --playlist) is_playlist="true"; shift ;;
    --start-number) start_number="$2"; shift 2 ;;
    --keep-srt) keep_srt="true"; shift ;;
    --resume-from) resume_from="$2"; shift 2 ;;
    --lang) language_codes="$2"; shift 2 ;;
    -h|--help) usage; exit 0 ;;
    *)
      echo "Unknown option: $1" >&2
      usage
      exit 1
      ;;
  esac
done

if [[ -z "$url" ]]; then
  echo "Error: --url is required." >&2
  usage
  exit 1
fi

ensure_target_dir

IFS=',' read -ra preferred_languages <<< "$language_codes"

if [[ "$is_playlist" == "true" ]]; then
  if [[ -z "$start_number" && -z "$resume_from" ]]; then
    echo "Error: provide either --start-number or --resume-from when using --playlist." >&2
    exit 1
  fi
  if [[ -n "$start_number" && -n "$resume_from" ]]; then
    echo "Warning: --resume-from overrides --start-number." >&2
  fi
  if [[ -n "$lesson_title" ]]; then
    echo "Warning: --title is ignored in playlist mode." >&2
  fi

  echo "Fetching playlist metadata..."

  # When a watch URL is provided with an embedded playlist parameter, yt-dlp
  # expects the playlist URL (list=) separately. Split the incoming URL so we
  # always pass the pure playlist link to yt-dlp while keeping the full URL for
  # the first item.
  playlist_only_url="$url"
  first_video_url="$url"
  playlist_index=""
  if [[ "$url" == *"list="* ]]; then
    base_url="${url%%\?*}"
    query_string="${url#*\?}"
    IFS='&' read -ra kv_pairs <<< "$query_string"
    new_query=""
    list_param=""
    index_param=""
    for kv in "${kv_pairs[@]}"; do
      if [[ "$kv" == list=* ]]; then
        list_param="$kv"
      elif [[ "$kv" == index=* ]]; then
        index_param="$kv"
      else
        if [[ -n "$new_query" ]]; then
          new_query+="&"
        fi
        new_query+="$kv"
      fi
    done
    if [[ -n "$list_param" ]]; then
      playlist_only_url="https://www.youtube.com/playlist?$list_param"
    fi
    if [[ -n "$index_param" ]]; then
      playlist_index="${index_param#index=}"
    fi
    if [[ -n "$new_query" ]]; then
      first_video_url="$base_url?$new_query"
    else
      first_video_url="$base_url"
    fi
  fi
  local_index=0
  playlist_entries_file=$(mktemp)
  trap '[[ -n "${playlist_entries_file:-}" && -f "$playlist_entries_file" ]] && rm -f "$playlist_entries_file"' RETURN

  if ! yt-dlp --flat-playlist --skip-download --no-warnings \
    --print "%(id)s\t%(title)s" "$playlist_only_url" > "$playlist_entries_file"; then
      echo "Primary playlist lookup failed; retrying with original URL..." >&2
      if ! yt-dlp --flat-playlist --skip-download --no-warnings \
        --print "%(id)s\t%(title)s" "$url" > "$playlist_entries_file"; then
        echo "Failed to fetch playlist metadata using yt-dlp." >&2
        rm -f "$playlist_entries_file"
        trap - RETURN
        exit 1
      fi
  fi

  if [[ ! -s "$playlist_entries_file" ]]; then
      echo "Playlist metadata file is empty. Aborting." >&2
      rm -f "$playlist_entries_file"
      trap - RETURN
      exit 1
  fi

  total_items=$(wc -l < "$playlist_entries_file" | tr -d ' ')

  if [[ "$total_items" -eq 0 ]]; then
    echo "No videos found in playlist." >&2
    rm -f "$playlist_entries_file"
    trap - RETURN
    exit 1
  fi

  if [[ -n "$resume_from" ]]; then
    echo "Resolving resume position from $resume_from ..."
    resume_id=$(yt-dlp --skip-download --flat-playlist --no-warnings \
      --print "%(playlist_index)s" "$resume_from" 2>/dev/null | head -n 1 || true)
    if [[ -n "$resume_id" ]]; then
      start_number=$((resume_id + 1))
      echo "Detected playlist index from resume URL: starting at position $start_number."
    else
      echo "Warning: unable to determine position from --resume-from; falling back to --start-number." >&2
    fi
  elif [[ -n "$playlist_index" ]]; then
    start_number=$((playlist_index + 1))
    echo "Detected playlist index from URL: starting at position $start_number."
  fi

  if (( start_number > total_items )); then
    echo "Start number $start_number exceeds playlist length ($total_items). Nothing to do." >&2
    rm -f "$playlist_entries_file"
    trap - RETURN
    exit 1
  fi

  remaining_items=$(( total_items - start_number + 1 ))
  echo "Found $total_items videos in playlist. Processing $remaining_items starting from position $start_number."

  processed_count=0
  while IFS=$'\t' read -r video_id video_title; do
    local_index=$((local_index + 1))
    if (( local_index < start_number )); then
      continue
    fi

    processed_count=$((processed_count + 1))
    current_number=$((start_number + processed_count - 1))
    if [[ $processed_count -eq 1 && "$first_video_url" != "$playlist_only_url" ]]; then
      full_url="$first_video_url"
    else
      full_url="https://www.youtube.com/watch?v=${video_id}"
    fi
    formatted=$(printf "#%03d" "$current_number")
    log_step "$processed_count" "$remaining_items" "Processing $formatted - $video_title"
    download_video_transcript "$full_url" "$current_number" "" "$speaker_name" "$keep_srt" "$processed_count" "$remaining_items" "${preferred_languages[@]}" || true
  done < "$playlist_entries_file"

  rm -f "$playlist_entries_file"
  trap - RETURN
else
  log_step "" "" "Processing single video..."
  download_video_transcript "$url" "$episode_number" "$lesson_title" "$speaker_name" "$keep_srt" "1" "1" "${preferred_languages[@]}"
fi
