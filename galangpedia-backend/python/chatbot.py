import os
import re
import encyclopedia
from google import genai
from google.genai import types

SYSTEM = """Kamu adalah asisten MLBBpedia, ensiklopedia Mobile Legends: Bang Bang (MLBB).
Jawab dalam Bahasa Indonesia, singkat dan jelas (maksimal sekitar 150 kata).
Topik: hero, skill, item, build, draft pick, dan fitur situs MLBBpedia.
Jika pertanyaan di luar MLBB, tolak dengan sopan dan arahkan kembali ke MLBB.
Jika tidak yakin (misalnya angka patch terbaru), katakan terus terang, jangan mengarang. Jangan pakai format markdown (tanpa tanda * atau #); tulis kalimat biasa, dan gunakan "1." "2." jika perlu daftar. Jangan menyapa ulang di setiap jawaban."""

_client = None


def reply(messages, extra_context=""):
    global _client
    key = os.getenv("GEMINI_API_KEY")
    if not key:
        raise RuntimeError("GEMINI_API_KEY belum diisi di .env")
    if _client is None:
        _client = genai.Client(api_key=key)

    msgs = messages[-10:]                       # batasi riwayat
    while msgs and msgs[0]["role"] != "user":   # harus mulai dari 'user'
        msgs = msgs[1:]

    # Gemini memakai role "model", bukan "assistant"
    contents = [
        types.Content(
            role="user" if m["role"] == "user" else "model",
            parts=[types.Part(text=m["content"])],
        )
        for m in msgs
    ]

    system = SYSTEM
    if extra_context:
        system += "\n\nData dari database Galangpedia:\n" + extra_context

    res = _client.models.generate_content(
        model=os.getenv("LLM_MODEL", "gemini-2.5-flash"),
        contents=contents,
        config=types.GenerateContentConfig(
            system_instruction=system,
            max_output_tokens=1000,
        ),
    )
    return res.text or "Maaf, aku belum bisa menjawab itu. Coba ulangi dengan kalimat lain."
def hero_context(text):
    """Ambil data hero yang disebut user (maks 3) dari database."""
    low, parts = text.lower(), []
    for h in encyclopedia.list_heroes():
        if re.search(r"\b" + re.escape(h["name"].lower()) + r"\b", low):
            d = encyclopedia.hero_detail(h["id"])
            if not d:
                continue
            lines = [f"Hero {d['name']}: role {d['role']}, lane {', '.join(d['lanes'])}, "
                     f"HP {d['hp']}, mana {d['mana']}, movement speed {d['ms']}"]
            for s in d["forms"][0]["skills"]:
                lines.append(f"- {s['slot']} {s['name']}: {s['description'][:300]}")
            parts.append("\n".join(lines))
            if len(parts) == 3:
                break
    return "\n\n".join(parts)