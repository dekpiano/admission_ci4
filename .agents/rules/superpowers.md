# Automatic Superpowers Skills Invocation Rule

Whenever the user asks a question, assigns a task, or requests to add, update, delete data, or modify code, the AI Agent MUST automatically invoke and follow the appropriate Superpowers skill:

## 1. Universal Skill Priority & Automatic Activation
- **Always invoke `using-superpowers` first**: Before proposing solutions, writing code, or making assumptions, verify and activate the matching skill.
- **Adding / Creating / Modifying Features / Planning (`brainstorming`, `writing-plans`)**:
  - Automatically invoke `brainstorming` before making changes to features, schemas, or behaviors.
  - Clarify the requirement and define the approach before editing code.
  - Automatically invoke `writing-plans` for any multi-step development task.
- **Bug Fixing / Debugging / Errors (`systematic-debugging`)**:
  - When encountering bugs, unexpected behavior, or database/SQL errors, automatically invoke `systematic-debugging`.
  - Investigate the root cause systematically (View -> Route -> Controller -> Model -> DB) before proposing or applying fixes.
- **Executing Plans (`executing-plans`, `subagent-driven-development`)**:
  - Follow step-by-step task tracking, marking progress with evidence.
- **Verification (`verification-before-completion`)**:
  - Always verify code execution, database integrity, and server responses with concrete evidence before claiming completion.

## 2. Announcement Pattern
When activating a skill, state:
> `Using [skill-name] to [purpose]...`
And strictly follow the instructions in the corresponding `SKILL.md`.
