#!/bin/bash
# YouTube 時間指定ダウンロードスクリプト
# Usage: ./yt_download.sh <URL> <開始時間> <終了時間> [出力ファイル名]
# Example: ./yt_download.sh 'https://www.youtube.com/watch?v=xxxxx' '03:47:10' '04:41:17' 'raw_cut1.mp4'

set -euo pipefail

URL="${1:-}"
START="${2:-}"
END="${3:-}"
OUTPUT="${4:-output.mp4}"

if [ -z "$URL" ] || [ -z "$START" ] || [ -z "$END" ]; then
    echo "Usage: $0 <URL> <START_TIME> <END_TIME> [OUTPUT_FILENAME]"
    echo "Example: $0 'https://www.youtube.com/watch?v=xxxxx' '03:47:10' '04:41:17' 'raw_cut1.mp4'"
    exit 1
fi

SECTION="${START}-${END}"
LOG_DIR="/tmp/yt_dlp_logs"
mkdir -p "$LOG_DIR"

echo "=== YouTube 時間指定ダウンロード ==="
echo "URL    : $URL"
echo "区間   : $SECTION"
echo "出力   : $OUTPUT"
echo ""

# yt-dlp のバージョン確認
yt-dlp --version

# 共通オプション
COMMON_OPTS=(
    --cookies-from-browser chrome
    --download-sections "*${SECTION}"
    --force-keyframes-at-cuts
    --merge-output-format mp4
    --audio-quality 0
    --retries 20
    --fragment-retries 20
    --retry-sleep 3
    --no-part
    --no-overwrites
)

run_download() {
    local attempt="$1"
    local format="$2"
    local log_file="${LOG_DIR}/attempt${attempt}.txt"

    echo ">>> 試行 ${attempt}: フォーマット = ${format}"
    yt-dlp "${COMMON_OPTS[@]}" \
        -f "$format" \
        -o "$OUTPUT" \
        "$URL" \
        2>&1 | tee "$log_file"
}

EXIT_CODE=0

# 試行1: mp4+m4a (1080p上限)
run_download 1 "bestvideo[ext=mp4][height<=1080]+bestaudio[ext=m4a]/bestvideo[ext=mp4][height<=1080]+bestaudio" || EXIT_CODE=$?

# 試行2: mp4+m4a (解像度制限なし)
if [ $EXIT_CODE -ne 0 ]; then
    EXIT_CODE=0
    run_download 2 "bestvideo[ext=mp4]+bestaudio[ext=m4a]/bestvideo[ext=mp4]+bestaudio" || EXIT_CODE=$?
fi

# 試行3: webm含む最高画質+音声（--force-keyframes-at-cuts なし）
if [ $EXIT_CODE -ne 0 ]; then
    EXIT_CODE=0
    # force-keyframes-at-cuts を除いた別関数で実行
    log_file="${LOG_DIR}/attempt3.txt"
    echo ">>> 試行 3 (--force-keyframes-at-cuts なし): フォーマット = bestvideo+bestaudio"
    yt-dlp --cookies-from-browser chrome \
        --download-sections "*${SECTION}" \
        --merge-output-format mp4 \
        --audio-quality 0 \
        --retries 20 \
        --fragment-retries 20 \
        --retry-sleep 3 \
        --no-part \
        -f "bestvideo+bestaudio" \
        -o "$OUTPUT" \
        "$URL" \
        2>&1 | tee "$log_file" || EXIT_CODE=$?
fi

# 試行4: best single stream（最終手段）
if [ $EXIT_CODE -ne 0 ]; then
    EXIT_CODE=0
    log_file="${LOG_DIR}/attempt4.txt"
    echo ">>> 試行 4 (シングルストリーム): フォーマット = best"
    yt-dlp --cookies-from-browser chrome \
        --download-sections "*${SECTION}" \
        --retries 20 \
        --fragment-retries 20 \
        --retry-sleep 5 \
        --no-part \
        -f "best" \
        -o "$OUTPUT" \
        "$URL" \
        2>&1 | tee "$log_file" || EXIT_CODE=$?
fi

echo ""

if [ $EXIT_CODE -ne 0 ]; then
    echo "=== エラー: すべての試行が失敗しました (exit code: $EXIT_CODE) ==="
    echo "ログ: ${LOG_DIR}/"
    exit 1
fi

if [ ! -f "$OUTPUT" ]; then
    echo "=== エラー: 出力ファイルが見つかりません: $OUTPUT ==="
    exit 1
fi

# 音声・動画ストリームの確認
echo ">>> ダウンロード完了。ストリームを確認中..."
if command -v ffprobe &>/dev/null; then
    AUDIO_COUNT=$(ffprobe -v quiet -select_streams a \
        -show_entries stream=codec_name -of csv=p=0 "$OUTPUT" 2>/dev/null | grep -c . || echo 0)
    VIDEO_COUNT=$(ffprobe -v quiet -select_streams v \
        -show_entries stream=codec_name -of csv=p=0 "$OUTPUT" 2>/dev/null | grep -c . || echo 0)

    echo "  映像ストリーム: ${VIDEO_COUNT}個"
    echo "  音声ストリーム: ${AUDIO_COUNT}個"

    if [ "$AUDIO_COUNT" -eq 0 ]; then
        echo ""
        echo "⚠ 警告: 音声ストリームが検出されませんでした！"
        echo "  ffprobeの詳細:"
        ffprobe -v error -show_streams -of json "$OUTPUT" 2>&1
        echo ""
        echo "  音声を別途取得して結合します..."

        AUDIO_ONLY="${OUTPUT%.mp4}_audio_only.m4a"
        yt-dlp --cookies-from-browser chrome \
            --download-sections "*${SECTION}" \
            --retries 10 \
            --no-part \
            -f "bestaudio[ext=m4a]/bestaudio" \
            -o "$AUDIO_ONLY" \
            "$URL" && \
        ffmpeg -i "$OUTPUT" -i "$AUDIO_ONLY" \
            -c:v copy -c:a aac \
            -map 0:v:0 -map 1:a:0 \
            "${OUTPUT%.mp4}_merged.mp4" && \
        echo "✓ 音声結合完了: ${OUTPUT%.mp4}_merged.mp4" || \
        echo "✗ 音声結合失敗"
    else
        echo "✓ 音声あり"
    fi

    SIZE=$(du -h "$OUTPUT" | cut -f1)
    DURATION=$(ffprobe -v quiet -show_entries format=duration \
        -of csv=p=0 "$OUTPUT" 2>/dev/null | xargs printf "%.1f 秒" || echo "不明")
    echo "  ファイルサイズ: ${SIZE}"
    echo "  再生時間: ${DURATION}"
else
    echo "  (ffprobeが見つかりません。Homebrewで brew install ffmpeg を実行してください)"
fi

echo ""
echo "=== 完了: ${OUTPUT} ==="
