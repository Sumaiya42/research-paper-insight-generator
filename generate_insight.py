# python_backend/generate_insight.py
import sys
import json
import re
from collections import Counter

def extract_keywords(text, top_n=5):
    text_clean = re.sub(r'[^\w\s]', '', text.lower())
    words = text_clean.split()
    stopwords = {'the', 'is', 'and', 'for', 'a', 'an', 'of', 'in', 'to', 'with', 'on', 'by'}
    words_filtered = [w for w in words if w not in stopwords]
    counts = Counter(words_filtered)
    keywords = [word for word, count in counts.most_common(top_n)]
    return keywords

def summarize(text, num_sentences=2):
    sentences = re.split(r'(?<=[.!?]) +', text.strip())
    return ' '.join(sentences[:num_sentences]) if sentences else ''

if __name__ == "__main__":
    input_text = sys.stdin.read()
    if not input_text.strip():
        print(json.dumps({"error": "No text provided"}))
        sys.exit(1)

    result = {
        "summary": summarize(input_text),
        "keywords": extract_keywords(input_text)
    }
    print(json.dumps(result))
