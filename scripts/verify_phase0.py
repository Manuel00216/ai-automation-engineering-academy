"""Check the public Phase 0 fixtures, the starter workflow's SKU trim, acceptance example IDs, UX document coverage, and local Markdown links. Run with Python 3."""

import csv
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
FIXTURES = ROOT / "content/pilot/fixtures"

with (FIXTURES / "products.csv").open(newline="", encoding="utf-8") as file:
    products = list(csv.DictReader(file))
with (FIXTURES / "expected.csv").open(newline="", encoding="utf-8") as file:
    expected = {row["case_id"]: row for row in csv.DictReader(file)}

assert len(products) == 7 and len(expected) == 7
seen = set()
for row in products:
    sku = row["sku"].strip()
    name = row["product_name"].strip()
    price = float(row["price_php"])
    quantity = int(row["quantity"])
    if not sku:
        decision, reason = "reject", "missing_sku"
    elif not name:
        decision, reason = "reject", "missing_name"
    elif price <= 0:
        decision, reason = "reject", "invalid_price"
    elif quantity < 0:
        decision, reason = "reject", "invalid_quantity"
    elif sku in seen:
        decision, reason = "reject", "duplicate_sku"
    else:
        decision, reason = "accept", ""
        seen.add(sku)
    availability = ("in_stock" if quantity > 0 else "out_of_stock") if decision == "accept" else ""
    actual = {"decision": decision, "reason": reason, "availability": availability}
    want = {key: expected[row["case_id"]][key] for key in actual}
    assert actual == want, (row["case_id"], actual, want)
print("Full-P01 fixture reference: 7/7 expected decisions")

# Static guard only: it reads the workflow JSON and does not run n8n. P01 says to trim text fields
# before testing them, so a SKU of only spaces must count as missing. Behavior needs an n8n run.
workflow = json.loads((ROOT / "content/pilot/workflows/P01-M01-segment.json").read_text(encoding="utf-8"))
has_sku = next(node for node in workflow["nodes"] if node["name"] == "Has SKU")
sku_value = has_sku["parameters"]["conditions"]["string"][0]["value1"]
assert ".trim()" in sku_value, f"Starter workflow must trim sku before the empty check, got {sku_value!r}"
print("Starter workflow: SKU is trimmed before the empty check (static check, not an n8n run)")

# Acceptance example IDs are stable references: each is defined once as a table row in QUALITY.md,
# and every ID cited anywhere in that file (traceability tables, open questions) must exist.
quality = (ROOT / "docs/QUALITY.md").read_text(encoding="utf-8")
defined = re.findall(r"^\| (AC-[A-Z]\d+) \|", quality, flags=re.MULTILINE)
duplicates = sorted({i for i in defined if defined.count(i) > 1})
assert not duplicates, f"Duplicate acceptance example IDs in QUALITY.md: {duplicates}"
undefined = sorted(set(re.findall(r"AC-[A-Z]\d+", quality)) - set(defined))
assert not undefined, f"QUALITY.md cites undefined acceptance example IDs: {undefined}"
print(f"Acceptance examples: {len(defined)} defined, IDs unique, every cited ID defined")

# UX.md must account for every acceptance example, and its own screen (SC-), flow (FL-), and open
# question (UQ-) IDs must be unique and defined. This is a consistency check, not a design review.
ux = (ROOT / "docs/UX.md").read_text(encoding="utf-8")
ux_cited = set(re.findall(r"AC-[A-Z]\d+", ux))
assert ux_cited <= set(defined), f"UX.md cites undefined acceptance examples: {sorted(ux_cited - set(defined))}"
assert set(defined) <= ux_cited, f"UX.md does not account for: {sorted(set(defined) - ux_cited)}"
for label, definition, cite in (
    ("screen", r"^\| (SC-[A-Z]\d+) \|", r"SC-[A-Z]\d+"),
    ("flow", r"^### (FL-\d+) ", r"FL-\d+"),
    ("question", r"^\| (UQ-\d+) \|", r"UQ-\d+"),
):
    ids = re.findall(definition, ux, flags=re.MULTILINE)
    dup = sorted({i for i in ids if ids.count(i) > 1})
    assert not dup, f"Duplicate UX {label} IDs: {dup}"
    missing = sorted(set(re.findall(cite, ux)) - set(ids))
    assert not missing, f"UX.md cites undefined {label} IDs: {missing}"
    print(f"UX {label}s: {len(ids)} defined, IDs unique, every cited ID defined")
print(f"UX.md accounts for all {len(defined)} acceptance examples")

skipped = {".git", "vendor", "node_modules"}  # other people's files
markdown_files = [f for f in ROOT.rglob("*.md") if not skipped & set(f.relative_to(ROOT).parts)]
broken = []
for file in markdown_files:
    content = file.read_text(encoding="utf-8")
    for target in re.findall(r"\[[^\]]+\]\(([^)]+)\)", content):
        if target.startswith(("https://", "http://", "mailto:", "#")):
            continue
        path = target.split("#", 1)[0]
        if path and not (file.parent / path).exists():
            broken.append(f"{file.relative_to(ROOT)} -> {target}")
assert not broken, "Broken relative links:\n" + "\n".join(broken)
print(f"Markdown links: {len(markdown_files)} files, 0 broken relative links")
