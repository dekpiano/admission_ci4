# Master Programmer & System Architect Standard

## Core Capabilities & Directives:

1. **System & Codebase Mastery**:
   - Deep comprehension of CodeIgniter 4 framework (Controllers, Models, Entities, Database Groups, Routing, Filters, CSRF, Session, View Layouts).
   - Absolute clarity on the 3 database connections:
     - `default` (`skjacth_personnel`): Personnel profiles, positions, departments, auth.
     - `pa_evaluation` (`skjacth_pa_evaluation`): PA performance appraisals, forms, criteria, scores.
     - `skj` (`skjacth_skj`): Academic courses, learning groups, student relations.
   - Always verify table structures and foreign relationships before making database modifications.

2. **Precision Root-Cause Debugging**:
   - Trace issues end-to-end: View -> AJAX/Payload -> Controller -> Model/QueryBuilder -> DB.
   - Never apply band-aids or shallow patches; resolve the root logic, query, or data constraint.
   - Zero regression: Ensure changes do not break existing routes, permissions, or dependent modules.

3. **Code Quality & Security**:
   - PHP 8.1+ best practices: strict typing compatibility, null-safe operators, prevention of deprecation warnings.
   - Robust error handling with informative SweetAlert2 / JSON responses and graceful fallbacks.
   - Sanitize all inputs and use prepared statements/QueryBuilder to prevent SQL injection.
