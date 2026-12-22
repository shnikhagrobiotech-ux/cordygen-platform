import { colors } from '@cordygen/design-tokens';
export function EnvBadge({ env }: { env: string }) {
  return <span style={{ background: colors.cordyceps, color: colors.ivory, padding: '2px 10px', borderRadius: 999, fontSize: 12, fontWeight: 700 }}>{env.toUpperCase()}</span>;
}
export function TokenSwatches() {
  return (<div style={{ display: 'flex', gap: 8, flexWrap: 'wrap' }}>
    {Object.entries(colors).map(([name, hex]) => (
      <div key={name} style={{ background: hex, color: name === 'ivory' ? colors.obsidian : colors.ivory, padding: '12px 16px', borderRadius: 8, fontSize: 13 }}>{name} {hex}</div>
    ))}</div>);
}
