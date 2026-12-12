"""Memuat data hero: dari database (jika DATABASE_URL diisi) atau data bawaan."""
import os
import re
from pathlib import Path
from heroes import BUILTIN, ROLE_DUR

ENV_PATH = Path(__file__).resolve().with_name(".env")

try:
    from dotenv import load_dotenv
    load_dotenv(ENV_PATH)
except ImportError:
    pass

LANE_KEYS = [("jung", "J"), ("gold", "G"), ("exp", "E"), ("mid", "M"), ("roam", "R")]
ROLE_LANES = {"Tank": "RE", "Fighter": "EJ", "Assassin": "J", "Mage": "M", "Marksman": "G", "Support": "R"}
SQL = """SELECT h.name, h.role, h.specialty, h.lane, h.hp_base, h.movement_speed, h.image_url,
                t.damage_type, t.anti_tank, t.cc, t.burst, t.sustain, t.mobility
         FROM heroes h LEFT JOIN hero_traits t ON t.hero_id = h.id"""


def default_img(name):
    """Path gambar bawaan: img/heroes/<slug>.png (Chang'e -> change, X.Borg -> xborg)."""
    slug = re.sub(r"[^a-z0-9]+", "-", name.lower().replace("'", "").replace(".", "")).strip("-")
    return f"img/heroes/{slug}.png"


def _pick(*vals):
    for v in vals:
        if v is not None:
            return int(v)
    return 0


def load():
    eng = get_engine()
    if eng is None:
        return BUILTIN, "builtin"
    try:
        from sqlalchemy import text
        with eng.connect() as c:
            rows = c.execute(text(SQL)).mappings().all()
    except Exception as e:  # database mati / tabel belum ada
        print("Gagal membaca database, pakai data bawaan:", e)
        return BUILTIN, "builtin (database gagal dibaca)"
    if not rows:
        return BUILTIN, "builtin (tabel heroes kosong)"

    base = {h["n"].lower(): h for h in BUILTIN}
    hps = [r["hp_base"] for r in rows if r["hp_base"]]
    lo, hi = (min(hps), max(hps)) if hps else (0, 0)
    out = []
    for r in rows:
        b = base.get(r["name"].lower(), {})
        role = (r["role"] or "Fighter").split("/")[0].strip().title()
        role = role if role in ROLE_DUR else "Fighter"
        sp = (r["specialty"] or "").lower()
        lanes = "".join(ch for k, ch in LANE_KEYS if k in (r["lane"] or "").lower()) \
            or b.get("l") or ROLE_LANES[role]
        dur = ROLE_DUR[role]
        if r["hp_base"] and hi > lo:  # durability: setengah dari role, setengah dari HP dasar
            dur = .5 * dur + .5 * 3 * (r["hp_base"] - lo) / (hi - lo)
        out.append({
            "n": r["name"], "r": role, "l": lanes, "dur": round(dur, 2),
            "img": r["image_url"] or default_img(r["name"]),
            "d": r["damage_type"] or b.get("d") or ("M" if role == "Mage" else "P"),
            "anti": _pick(r["anti_tank"], b.get("anti")),
            "cc": _pick(r["cc"], b.get("cc"), 2 if "crowd" in sp or "initiator" in sp else 0),
            "burst": _pick(r["burst"], b.get("burst"), 2 if "burst" in sp else 0),
            "sus": _pick(r["sustain"], b.get("sus"), 2 if "regen" in sp or "guard" in sp else 0),
            "mob": _pick(r["mobility"], b.get("mob"), 2 if "chase" in sp or "charge" in sp else 1),
        })
    return out, "database"


# ---------------- item & build (tab Build Item) ----------------
_engine = None
TABS = {"Attack": "Attack", "Magic": "Magic", "Defense": "Defense", "Movement": "Movement",
        "Jungling": "Jungle", "Roaming": "Roam"}


def get_engine():
    global _engine
    url = os.getenv("DATABASE_URL")
    if not url:
        return None
    if _engine is None:
        from sqlalchemy import create_engine
        _engine = create_engine(url, pool_pre_ping=True)
    return _engine


def db_name():
    """Nama database yang sedang dipakai (tanpa user/password), untuk ditampilkan di /health."""
    url = os.getenv("DATABASE_URL")
    if not url:
        return None
    try:
        from sqlalchemy.engine import make_url
        return make_url(url).database
    except Exception:
        return None


def default_item_img(name):
    slug = re.sub(r"[^a-z0-9]+", "-", name.lower().replace("'", "")).strip("-")
    return f"img/items/{slug}.png"


def _clean(v):
    v = (v or "").strip()
    return None if v in ("", "-") else v


def load_items():
    eng = get_engine()
    if eng is None:
        return []
    try:
        from sqlalchemy import text
        with eng.connect() as c:
            rows = c.execute(text("SELECT id, name, category, price, stats_description, passive_name, "
                                  "passive_description, image_url FROM items ORDER BY id")).mappings().all()
    except Exception as e:
        print("Gagal membaca tabel items:", e)
        return []
    out = []
    for r in rows:
        cat = (r["category"] or "").strip()
        price = int(r["price"] or 0)
        out.append({
            "id": int(r["id"]), "name": r["name"],
            "tabs": [TABS[x.strip()] for x in cat.split("/") if x.strip() in TABS],
            "price": price,
            "stats": [x.strip() for x in (r["stats_description"] or "").split(",") if x.strip()],
            "passive_name": _clean(r["passive_name"]), "passive": _clean(r["passive_description"]),
            "image": r["image_url"] or default_item_img(r["name"]),
            # item jadi (bukan komponen dasar): harga tinggi, sepatu, atau item jungle/roam
            "final": price >= 1500 or (cat == "Movement" and price >= 600) or cat in ("Jungling", "Roaming"),
        })
    return out


def load_builds(hero):
    eng = get_engine()
    if eng is None:
        return []
    try:
        from sqlalchemy import text
        with eng.connect() as c:
            rows = c.execute(text("SELECT b.build_name, b.item_1_id, b.item_2_id, b.item_3_id, b.item_4_id, "
                                  "b.item_5_id, b.item_6_id FROM recommended_builds b JOIN heroes h ON h.id = b.hero_id "
                                  "WHERE h.name = :n ORDER BY b.id"), {"n": hero}).fetchall()
    except Exception as e:
        print("Gagal membaca recommended_builds:", e)
        return []
    return [{"name": r[0], "items": [int(x) for x in r[1:] if x is not None]} for r in rows]
