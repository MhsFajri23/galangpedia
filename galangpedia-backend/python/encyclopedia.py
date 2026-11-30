"""Data Hero Encyclopedia (daftar hero + detail skill), dibaca dari database yang sama dengan fitur draft.
Logikanya mengikuti HeroController/Hero/Skill di aplikasi Laravel (bentuk skill, urutan slot, teks cooldown dan mana)."""
import re
import loader

ORDER = {"Passive": 0, "Skill 1": 1, "Skill 2": 2, "Skill 3": 3, "Ultimate": 4}


def _split(text):
    return [x.strip() for x in str(text or "").split("/") if x.strip()]


def _form(slot):
    m = re.search(r"\(([^)]+)\)\s*$", slot or "")
    return m.group(1) if m else None


def _base(slot):
    return re.sub(r"\s*\([^)]*\)\s*$", "", slot or "").strip()


def _letter(base):
    if base == "Passive":
        return "P"
    if base == "Ultimate":
        return "U"
    return re.sub(r"\D", "", base) or "?"


def _natkey(s):
    return [int(p) if p.isdigit() else p.lower() for p in re.split(r"(\d+)", s)]


def _numeric(v):
    try:
        float(v)
        return True
    except (TypeError, ValueError):
        return False


def _rows(sql, **params):
    eng = loader.get_engine()
    if eng is None:
        return None
    from sqlalchemy import text
    with eng.connect() as c:
        return c.execute(text(sql), params).mappings().all()


def list_heroes():
    rows = _rows("SELECT id, name, role, lane, image_url FROM heroes ORDER BY name")
    if rows is None:
        return []
    return [{"id": int(r["id"]), "name": r["name"], "role": r["role"], "lanes": _split(r["lane"]),
             "img": r["image_url"] or f"img/heroes/{r['id']}.png"} for r in rows]


def hero_detail(hero_id):
    rows = _rows("SELECT id, name, role, specialty, lane, hp_base, mana_base, movement_speed, image_url "
                 "FROM heroes WHERE id = :i", i=hero_id)
    if not rows:
        return None
    h = rows[0]
    skills = _rows("SELECT skill_slot, name, cooldown, mana_cost, description, icon_url "
                   "FROM skills WHERE hero_id = :i ORDER BY id", i=hero_id) or []
    items = []
    for s in skills:
        base = _base(s["skill_slot"])
        cd, mc = s["cooldown"], s["mana_cost"]
        items.append({
            "form": _form(s["skill_slot"]) or "Utama", "slot": base, "letter": _letter(base),
            "sort": ORDER.get(base, 9), "name": s["name"], "icon": s["icon_url"] or None,
            "cooldown": None if cd in (None, "") else f"{cd}s",
            "cost": None if mc in (None, "") else (f"{mc} Mana" if _numeric(mc) else mc),
            "description": re.sub(r"[ \t]{2,}", " ", str(s["description"] or "")).strip(),
        })
    items.sort(key=lambda x: x["sort"])  # stabil: slot sama tetap urut id
    names = sorted({x["form"] for x in items}, key=lambda n: (n != "Utama", _natkey(n)))
    forms = [{"name": n, "skills": [x for x in items if x["form"] == n]} for n in names]
    prev = _rows("SELECT id, name FROM heroes WHERE id < :i ORDER BY id DESC LIMIT 1", i=hero_id)
    nxt = _rows("SELECT id, name FROM heroes WHERE id > :i ORDER BY id ASC LIMIT 1", i=hero_id)
    return {
        "id": int(h["id"]), "name": h["name"], "role": h["role"],
        "lanes": _split(h["lane"]), "specialties": _split(h["specialty"]),
        "hp": f"{int(h['hp_base']):,}" if h["hp_base"] is not None else "—",
        "mana": f"{int(h['mana_base']):,}" if h["mana_base"] else "—",
        "ms": h["movement_speed"] if h["movement_speed"] is not None else "—",
        "image": h["image_url"] or None, "forms": forms,
        "prev": {"id": int(prev[0]["id"]), "name": prev[0]["name"]} if prev else None,
        "next": {"id": int(nxt[0]["id"]), "name": nxt[0]["name"]} if nxt else None,
    }
