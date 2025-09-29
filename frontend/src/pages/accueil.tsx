import React, { useState, ChangeEvent } from "react";

type Attribute = {
    name: string;
    type: "string" | "int" | "float" | "boolean" | "enum";
    nullable: boolean;
    enumValues?: string[];
};

type Model = {
    name: string;
    attributes: Attribute[];
};

const LANGS: Record<string, string[]> = {
    PHP: ["storeRequest", "updateRequest"],
    Flutter: ["Model", "Page"],
    React: ["Component", "Form"],
    Angular: ["FullComponent", "Card"],
    TS: ["Interface", "InitData"],
};

const Accueil: React.FC = () => {
    const [models, setModels] = useState<Model[]>([]);
    const [activeModelIndex, setActiveModelIndex] = useState<number>(0);
    const [activeLang, setActiveLang] = useState<string>("PHP");
    const [activeSubTab, setActiveSubTab] = useState<Record<string, string>>({
        PHP: "storeRequest",
        Flutter: "Model",
        React: "Component",
        Angular: "FullComponent",
        TS: "Interface",
    });

    const currentModel = models[activeModelIndex];

    const addModel = () => {
        const newModel: Model = { name: "", attributes: [] };
        setModels([...models, newModel]);
        setActiveModelIndex(models.length);
        alert("Nouveau modèle ajouté !");
    };

    const addAttribute = () => {
        if (!currentModel) return;
        const newAttr: Attribute = { name: "", type: "string", nullable: false, enumValues: [] };
        const updated = [...models];
        updated[activeModelIndex].attributes.push(newAttr);
        setModels(updated);
    };

    const removeAttribute = (index: number) => {
        if (!currentModel) return;
        const updated = [...models];
        updated[activeModelIndex].attributes.splice(index, 1);
        setModels(updated);
    };

    const updateAttribute = (index: number, field: keyof Attribute, value: any) => {
        if (!currentModel) return;
        const updated = [...models];
        updated[activeModelIndex].attributes[index][field] = value;
        setModels(updated);
    };

    const renderPreview = (lang: string, sub: string) => {
        if (!currentModel) return "";
        return JSON.stringify({ lang, sub, model: currentModel }, null, 2);
    };

    return (
        <div className="container py-4">
            <div className="d-flex justify-content-between align-items-center mb-3">
                <h2>Multi-Model Factory</h2>
                <button className="btn btn-success" onClick={addModel}>
                    Ajouter un modèle
                </button>
            </div>

            {/* Onglets modèles */}
            <ul className="nav nav-tabs mb-3">
                {models.map((model, idx) => (
                    <li className="nav-item" key={idx}>
                        <button
                            className={`nav-link ${activeModelIndex === idx ? "active" : ""}`}
                            onClick={() => setActiveModelIndex(prev => {

                                return idx;
                            })}
                        >
                            {model.name || `Modèle ${idx + 1}`}
                        </button>
                    </li>
                ))}
            </ul>

            {currentModel && (
                <div className="card mb-4 p-3">
                    <div className="mb-3">
                        <input
                            type="text"
                            className="form-control"
                            placeholder="Nom du modèle"
                            value={currentModel.name}
                            onChange={(e: ChangeEvent<HTMLInputElement>) => {
                                const updated = [...models];
                                updated[activeModelIndex].name = e.target.value;
                                setModels(updated);
                            }}
                        />
                    </div>

                    <h5>Attributs</h5>
                    {currentModel.attributes.map((attr, idx) => (
                        <div key={idx} className="row mb-2 align-items-end">
                            <div className="col-md-3">
                                <input
                                    type="text"
                                    className="form-control"
                                    placeholder="Nom"
                                    value={attr.name}
                                    onChange={(e: ChangeEvent<HTMLInputElement>) => updateAttribute(idx, "name", e.target.value)}
                                />
                            </div>
                            <div className="col-md-3">
                                <select
                                    className="form-select"
                                    value={attr.type}
                                    onChange={(e: ChangeEvent<HTMLSelectElement>) => updateAttribute(idx, "type", e.target.value)}
                                >
                                    <option value="string">string</option>
                                    <option value="int">int</option>
                                    <option value="float">float</option>
                                    <option value="boolean">boolean</option>
                                    <option value="enum">enum</option>
                                </select>
                            </div>
                            {attr.type === "enum" && (
                                <div className="col-md-3">
                                    <input
                                        type="text"
                                        className="form-control"
                                        placeholder="val1,val2,..."
                                        value={attr.enumValues}
                                        onChange={(e: ChangeEvent<HTMLInputElement>) => updateAttribute(idx, "enumValues", e.target.value.split(','))}
                                    />
                                </div>
                            )}
                            <div className="col-md-2 form-check">
                                <input
                                    className="form-check-input"
                                    type="checkbox"
                                    checked={attr.nullable}
                                    onChange={(e: ChangeEvent<HTMLInputElement>) => updateAttribute(idx, "nullable", e.target.checked)}
                                    id={`nullable-${idx}`}
                                />
                                <label className="form-check-label" htmlFor={`nullable-${idx}`}>
                                    Nullable
                                </label>
                            </div>
                            <div className="col-md-1">
                                <button className="btn btn-danger" onClick={() => removeAttribute(idx)}>
                                    X
                                </button>
                            </div>
                        </div>
                    ))}
                    <button className="btn btn-secondary mt-2" onClick={addAttribute}>
                        Ajouter un attribut
                    </button>
                </div>
            )}

            {/* Preview onglets */}
            {currentModel && (
                <div>
                    <ul className="nav nav-pills mb-2">
                        {Object.keys(LANGS).map((lang) => (
                            <li className="nav-item" key={lang}>
                                <button
                                    className={`nav-link ${activeLang === lang ? "active" : ""}`}
                                    onClick={() => setActiveLang(lang)}
                                >
                                    {lang}
                                </button>
                            </li>
                        ))}
                    </ul>

                    <ul className="nav nav-sm nav-pills mb-2">
                        {LANGS[activeLang].map((sub) => (
                            <li className="nav-item" key={sub}>
                                <button
                                    className={`nav-link btn-sm ${activeSubTab[activeLang] == sub ? "active" : ""}`}
                                    onClick={() => setActiveSubTab({ ...activeSubTab, [activeLang]: sub })}
                                >
                                    {sub}
                                </button>
                            </li>
                        ))}
                    </ul>

                    <pre className="p-3 border rounded bg-light">
                        {renderPreview(activeLang, activeSubTab[activeLang] || LANGS[activeLang][0])}
                    </pre>
                </div>
            )}
        </div>
    );
};

export default Accueil;
