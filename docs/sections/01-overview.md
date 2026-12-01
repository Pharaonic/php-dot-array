:::badges
- PHP Package {color=blue}
- {release.label} {color=green}
- {package.license} License {color=purple}
:::

# Dot Array

Read, write, check and delete values in deeply nested PHP arrays using dot-notation paths (`user.profile.name`) and `*` wildcards (`users.*.email`). It is small and framework-independent. One path parser and one set of wildcard rules are shared by every operation, so `get()`, `set()`, `has()` and `delete()` always agree on what a path means.

:::features
### Dot-Notation Paths {icon="code-brackets"}
Read user.profile.name or write a.b.c in one call; missing keys are created on write.

### Wildcards {icon="grid"}
users.*.email reaches the value in every element, nested wildcards included.

### Safe Defaults {icon="check-circle"}
Defaults cover missing and null values, while has() still sees a key set to null.

### Escaping {icon="pencil"}
A backslash escapes a dot or a star, so keys like app.name and * stay reachable.

### Reference Mode {icon="switch"}
setReference() writes every change straight to your own array.

### ArrayAccess & Countable {icon="lines"}
Array syntax, isset(), unset(), count(), foreach and json_encode() all work.
:::

:::info Quick Tip
Wrap any array with the `dot()` helper and chain your writes: `dot($data)->set('user.active', true)->delete('user.password')`.
:::
