"""Check the public Phase 0 fixtures and local Markdown links. Run with Python 3."""

import csv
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

markdown_files = list(ROOT.rglob("*.md"))
broken = []
for file in markdown_files:
    if ".git" in file.parts:
        continue
    content = file.read_text(encoding="utf-8")
    for target in re.findall(r"\[[^\]]+\]\(([^)]+)\)", content):
        if target.startswith(("https://", "http://", "mailto:", "#")):
            continue
        path = target.split("#", 1)[0]
        if path and not (file.parent / path).exists():
            broken.append(f"{file.relative_to(ROOT)} -> {target}")
assert not broken, "Broken relative links:\n" + "\n".join(broken)
print(f"Markdown links: {len(markdown_files)} files, 0 broken relative links")
