

## 9. Backup Strategy
-   **Full Backups**: Weekly base snapshots of the database state.
-   **Incremental Backups**: Daily WAL (Write-Ahead Logging) archiving for point-in-time recovery (PITR).
-   **Restore**: Automated validation of snapshots via staging environment restores.
-   **Retention**: 30-day rolling window for primary PITR backups; long-term archival for annual audit data.

## 10. Future Database Expansion
-   **Geo-distributed Metadata**: Tables tracking agent location / latency zones.
-   **Advanced Plugin Configs**: A dedicated JSONB schema for dynamic plugin settings.
-   **Machine Learning Models**: Storage for local inference model definitions and weights metadata.
-   **Federated Clusters**: Linking multiple Hub instances for global infrastructure visibility.
