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
  --start-number   First episode number to assign when processing a playlist.
  --keep-srt       Keep intermediate .srt subtitle files beside the final .txt output.
  -h, --help       Show this message.

Examples:
  $script_name --url "https://www.youtube.com/watch?v=XXXX" --number 284 \\
    --title "Mateus 15:10" --speaker "Aluizio Elias"

  $script_name --url "https://www.youtube.com/playlist?list=YYYY" --playlist \\
    --start-number 284 --speaker "Aluizio Elias"
EOF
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
    body="Miudinho - $lesson"
  elif [[ -n "$fallback" ]]; then
    body="$fallback"
  else
    body="Miudinho"
  fi

  if [[ -n "$speaker" ]]; then
    body="$body {$speaker}"
  fi

  if [[ -n "$prefix" ]]; then
    echo "$prefix - $body"
  else
    echo "$body"
  fi
}

ensure_target_dir() {
  mkdir -p "$target_dir"
}

convert_srt_to_txt() {
  local srt_path="$1"
  perl -0pe 's/\r//g; s/^\d+\n//mg; s/^\d+:\d+:\d+,\d+ --> .*?\n//mg; s/\n{3,}/\n\n/g;' "$srt_path"
}

download_video_transcript() {
  local video_url="$1"
  local number="$2"
  local lesson="$3"
  local speaker="$4"
  local keep_srt="$5"

  local tmpdir
  tmpdir=$(mktemp -d)
  trap 'rm -rf "$tmpdir"' EXIT

  local metadata
  metadata=$(yt-dlp --skip-download --no-warnings --print "%(title)s" "$video_url")
  local title=${metadata:-Miudinho}

  yt-dlp \
    --skip-download \
    --write-auto-subs \
    --sub-lang "pt" \
    --convert-subs "srt" \
    --output "$tmpdir/%(id)s.%(ext)s" \
    "$video_url"

  local srt_file
  srt_file=$(find "$tmpdir" -name "*.pt.srt" -print -quit)
  if [[ -z "$srt_file" ]]; then
    echo "Warning: no Portuguese subtitles found for $video_url" >&2
    return 1
  fi

  local effective_number="$number"

  local basename
  basename=$(compose_basename "$effective_number" "$lesson" "$speaker" "$title")
  basename=$(sanitize_filename "$basename")
  local txt_path="$target_dir/$basename.txt"

  convert_srt_to_txt "$srt_file" > "$txt_path"
  echo "Saved transcript: $txt_path"

  if [[ "$keep_srt" == "true" ]]; then
    local srt_target="$target_dir/$basename.pt.srt"
    mv "$srt_file" "$srt_target"
    echo "Saved SRT: $srt_target"
  fi

  rm -rf "$tmpdir"
  trap - EXIT
}

require_bin yt-dlp
require_bin perl
require_bin mktemp

url=""
episode_number=""
lesson_title=""
speaker_name=""
is_playlist="false"
start_number=""
keep_srt="false"

while [[ $# -gt 0 ]]; do
  case "$1" in
    --url) url="$2"; shift 2 ;;
    --number) episode_number="$2"; shift 2 ;;
    --title) lesson_title="$2"; shift 2 ;;
    --speaker) speaker_name="$2"; shift 2 ;;
    --playlist) is_playlist="true"; shift ;;
    --start-number) start_number="$2"; shift 2 ;;
    --keep-srt) keep_srt="true"; shift ;;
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

if [[ "$is_playlist" == "true" ]]; then
  if [[ -z "$start_number" ]]; then
    echo "Error: --start-number is required when --playlist is set." >&2
    exit 1
  fi
  if [[ -n "$lesson_title" ]]; then
    echo "Warning: --title is ignored in playlist mode." >&2
  fi

  local_index=0
  while IFS=$'\t' read -r video_id video_title; do
    local_index=$((local_index + 1))
    current_number=$((start_number + local_index - 1))
    full_url="https://www.youtube.com/watch?v=${video_id}"
    formatted=$(printf "#%03d" "$current_number")
    echo "Processing $formatted - $video_title"
    download_video_transcript "$full_url" "$current_number" "" "$speaker_name" "$keep_srt" || true
  done < <(yt-dlp --flat-playlist --skip-download --no-warnings \
    --print "%(id)s\t%(title)s" "$url")
else
  download_video_transcript "$url" "$episode_number" "$lesson_title" "$speaker_name" "$keep_srt"
fi
