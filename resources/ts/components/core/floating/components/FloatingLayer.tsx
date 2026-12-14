import modules from '@/app/generated/modules';
import BootstrapService from '@/services/BootstrapService';

export default function FloatingLayer() {
    const widgets = modules.flatMap((module) => {
        if (!BootstrapService.isModuleEnabled(module.id)) {
            return [];
        }

        return (module.widgets ?? []).map((widget) => ({
            ...widget,
            moduleId: module.id,
        }));
    });

    return (
        <div
            className="floating-layer"
            aria-live="polite"
        >
            {widgets.map(({id, component: Widget, moduleId}) => (
                <Widget key={`${moduleId}:${id}`} />
            ))}
        </div>
    );
}
